<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::with('types')->orderBy('name')->get();
        return view('destination.index', compact('destinations'));
    }

    // Zobrazí detail destinácie
    public function show(Request $request, $id)
    {
        $destination = Destination::with(['types', 'monthlyTemperatures'])->findOrFail($id);

        $validated = $request->validate(['month' => 'sometimes|integer|between:1,12']);
        $month = (int) ($validated['month'] ?? date('n'));
        $tempData = $destination->temperatureForMonth($month);
        $weather = $this->fetchCurrentWeather($destination->latitude, $destination->longitude);

        $exchangeRate = null;
        if ($destination->currency_code !== 'EUR') {
            $exchangeRate = $this->fetchExchangeRate($destination->currency_code);
        }

        $whyNow = $this->generateWhyNow($destination, $tempData, $month);

        return view('destination.show', compact(
            'destination', 'month', 'tempData', 'weather', 'exchangeRate', 'whyNow'
        ));
    }

    // Porovnanie dvoch destinácií
    public function compare(Request $request)
    {
        $validation = Validator::make($request->query(), [
            'ids' => 'required|array|list|size:2',
            'ids.*' => 'bail|required|integer|distinct|exists:destinations,id',
            'month' => 'sometimes|integer|between:1,12',
        ]);
        if ($validation->fails() && !$request->expectsJson()) {
            return redirect()->route('home')->with('error', 'Na porovnanie vyber dve rôzne dostupné destinácie a platný mesiac.');
        }
        $validated = $validation->validate();

        $month = (int) ($validated['month'] ?? date('n'));
        $destinations = Destination::with(['types', 'monthlyTemperatures'])->findMany($validated['ids']);

        $data = $destinations->map(function ($d) use ($month) {
            return [
                'destination'  => $d,
                'tempData'     => $d->temperatureForMonth($month),
                'exchangeRate' => $d->currency_code !== 'EUR'
                    ? $this->fetchExchangeRate($d->currency_code)
                    : null,
            ];
        });

        return view('destination.compare', compact('data', 'month'));
    }

    private function fetchCurrentWeather(float $lat, float $lon): ?array
    {
        $apiKey = config('services.openweathermap.key');
        if (!$apiKey) {
            return null;
        }

        try {
            $response = $this->apiClient()->get('https://api.openweathermap.org/data/2.5/weather', [
                'lat'   => $lat,
                'lon'   => $lon,
                'appid' => $apiKey,
                'units' => 'metric',
                'lang'  => 'sk',
            ]);

            if ($response->successful() && isset($response->json()['main'])) {
                $data = $response->json();
                return [
                    'temp'        => round($data['main']['temp']),
                    'feels_like'  => round($data['main']['feels_like']),
                    'description' => $data['weather'][0]['description'] ?? '',
                    'icon'        => $data['weather'][0]['icon'] ?? '',
                    'city'        => $data['name'],
                ];
            }

            // Fallback na najbližšie mesto s dostupnou predpoveďou.
            $fallback = $this->apiClient()->get('https://api.openweathermap.org/data/2.5/find', [
                'lat'   => $lat,
                'lon'   => $lon,
                'cnt'   => 1,
                'appid' => $apiKey,
                'units' => 'metric',
                'lang'  => 'sk',
            ]);

            if ($fallback->successful()) {
                $nearest = $fallback->json()['list'][0] ?? null;
                if ($nearest && isset($nearest['main'])) {
                    return [
                        'temp'        => round($nearest['main']['temp']),
                        'feels_like'  => round($nearest['main']['feels_like']),
                        'description' => $nearest['weather'][0]['description'] ?? '',
                        'icon'        => $nearest['weather'][0]['icon'] ?? '',
                        'city'        => $nearest['name'] ?? 'Najbližšie mesto',
                    ];
                }
            }

            Log::warning('OpenWeatherMap unsuccessful response', [
                'status' => $response->status(),
            ]);
        } catch (\Exception $e) {
            Log::warning('OpenWeatherMap request failed', ['exception_type' => $e::class]);
        }

        return null;
    }

    private function fetchExchangeRate(string $currency): ?float
    {
        // Try Frankfurter first
        try {
            $response = $this->apiClient()->get('https://api.frankfurter.app/latest', [
                'from' => 'EUR',
                'to'   => $currency,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $rate = $data['rates'][$currency] ?? null;
                if ($rate !== null) {
                    return $rate;
                }
            }
        } catch (\Exception $e) {
            Log::warning('Frankfurter error: ' . $e->getMessage(), ['currency' => $currency]);
        }

        // Fallback: open.er-api.com supports more currencies (AED, PEN, MAD, ...)
        try {
            $response = $this->apiClient()->get('https://open.er-api.com/v6/latest/EUR');

            if ($response->successful()) {
                $data = $response->json();
                return $data['rates'][$currency] ?? null;
            }
        } catch (\Exception $e) {
            Log::warning('open.er-api error: ' . $e->getMessage(), ['currency' => $currency]);
        }

        return null;
    }

    private function apiClient()
    {
        return Http::connectTimeout(2)->timeout(3);
    }

    private function generateWhyNow(Destination $dest, $tempData, int $month): string
    {
        $monthNames = [
            1 => 'januári', 2 => 'februári', 3 => 'marci', 4 => 'apríli',
            5 => 'máji', 6 => 'júni', 7 => 'júli', 8 => 'auguste',
            9 => 'septembri', 10 => 'októbri', 11 => 'novembri', 12 => 'decembri',
        ];

        $monthName = $monthNames[$month] ?? '';
        $types = $dest->types->pluck('name')->join(', ');
        $text = "V {$monthName} je {$dest->name} skvelou voľbou";

        if ($tempData) {
            $text .= " s priemernou teplotou {$tempData->avg_temp}°C";
            if ($tempData->avg_temp >= 25) {
                $text .= " - ideálne počasie na oddych a plávanie";
            } elseif ($tempData->avg_temp >= 15) {
                $text .= " - príjemné počasie na prechádzky a turistiku";
            } else {
                $text .= " - chladnejšie počasie vhodné na kultúrne zážitky";
            }
        }

        if ($types) {
            $text .= ". Destinácia ponúka: {$types}.";
        }

        return $text;
    }
}
