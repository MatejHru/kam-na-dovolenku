<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\DestinationType;
use App\Models\DestinationView;
use App\Models\PageVisit;
use App\Models\Search;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class SearchController extends Controller
{
    // Úvodná stránka s formulárom
    public function index(Request $request)
    {
        $ip   = $request->ip();
        $salt = config('app.key');
        PageVisit::create([
            'ip_hash'    => hash('sha256', $ip . $salt),
            'visited_at' => now(),
        ]);

        $types = DestinationType::all();
        return view('search.index', compact('types'));
    }

    // Spracovanie formulára a zobrazenie výsledkov
    public function results(Request $request)
    {
        $validated = $request->validate([
            'month'            => 'nullable|integer|between:1,12|required_without:start_date|prohibits:start_date,end_date',
            'start_date'       => 'nullable|date_format:Y-m-d|required_without:month|required_with:end_date',
            'end_date'         => 'nullable|date_format:Y-m-d|after_or_equal:start_date|required_with:start_date',
            'days'             => 'nullable|integer|between:1,365|required_without:start_date',
            'types'            => 'required|array|list|min:1',
            'types.*'          => 'required|string|distinct|exists:destination_types,slug',
            'temperature_pref' => 'required|in:hot,warm,pleasant,any',
            'distance_pref'    => 'required|in:short,medium,any',
        ]);

        if (isset($validated['start_date'])) {
            $start = Carbon::parse($validated['start_date'], 'UTC');
            $end = Carbon::parse($validated['end_date'], 'UTC');
            $days = (int) $start->diffInDays($end) + 1;
            if ($days > 365) {
                throw ValidationException::withMessages(['end_date' => 'Rozsah môže mať najviac 365 dní.']);
            }
            $month = $start->month;
        } else {
            $month = (int) $validated['month'];
            $days = (int) $validated['days'];
        }
        $selectedTypes = $validated['types'];
        $tempPref      = $validated['temperature_pref'];
        $distancePref  = $validated['distance_pref'];

        // Uloženie vyhľadávania pre štatistiky
        $search = Search::create([
            'month'            => $month,
            'days'             => $days,
            'temperature_pref' => $tempPref,
            'distance_pref'    => $distancePref,
            'types'            => $selectedTypes,
            'created_at'       => now(),
        ]);

        // Filtrovanie destinácií
        $query = Destination::with(['types', 'monthlyTemperatures' => function ($q) use ($month) {
            $q->where('month', $month);
        }]);

        if ($distancePref === 'short') {
            $query->where('flight_hours', '<=', 3);
        } elseif ($distancePref === 'medium') {
            $query->where('flight_hours', '<=', 5);
        }

        $query->whereHas('types', function ($q) use ($selectedTypes) {
            $q->whereIn('slug', $selectedTypes);
        });

        $destinations = $query->get();

        // Zoradiť podľa miery zhody
        $results = $destinations->map(function ($dest) use ($tempPref, $selectedTypes) {
            $score   = 0;
            $reasons = [];
            $tempData = $dest->monthlyTemperatures->first();

            if ($tempData) {
                $avg = $tempData->avg_temp;
                $matchesTemp = match ($tempPref) {
                    'hot'      => $avg >= 30,
                    'warm'     => $avg >= 20 && $avg < 30,
                    'pleasant' => $avg >= 10 && $avg < 20,
                    default    => true,
                };
                if ($matchesTemp) {
                    $score += 3;
                    $reasons[] = "Teplota {$avg}°C zodpovedá vašej preferencii";
                }
            }

            $destSlugs = $dest->types->pluck('slug')->toArray();
            $matched   = array_intersect($selectedTypes, $destSlugs);
            $score += count($matched) * 2;
            foreach ($dest->types->whereIn('slug', $matched) as $type) {
                $reasons[] = "Ponúka: {$type->name}";
            }

            return [
                'destination' => $dest,
                'tempData'    => $tempData,
                'score'       => $score,
                'reasons'     => $reasons,
            ];
        })->sortByDesc('score')->values();

        // Zaloguj každú destináciu z výsledkov pre štatistiku "čo ľudia hľadajú"
        foreach ($results as $item) {
            DestinationView::create([
                'destination_id' => $item['destination']->id,
                'search_id'      => $search->id,
                'viewed_at'      => now(),
            ]);
        }

        return view('search.results', compact('results', 'month', 'days', 'search'));
    }
}
