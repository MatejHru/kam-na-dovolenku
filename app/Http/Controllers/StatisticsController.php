<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationView;
use App\Models\PageVisit;
use App\Models\Search;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index()
    {
        // 1. Celková a unikátna návštevnosť
        $totalVisits  = PageVisit::count();

        // Unikátna = distinct IP hash za posledných 60 minút
        $uniqueVisits = PageVisit::where('visited_at', '>=', now()->subMinutes(60))
            ->distinct('ip_hash')
            ->count('ip_hash');

        // 2. Návštevnosť podľa dennej doby — PHP grouping (funguje SQLite aj MySQL)
        $allVisits = PageVisit::pluck('visited_at');

        $timeSlots   = ['6:00–15:00', '15:00–21:00', '21:00–24:00', '0:00–6:00'];
        $visitCounts = [0, 0, 0, 0];

        foreach ($allVisits as $v) {
            $hour = Carbon::parse($v)->hour;
            if ($hour >= 6 && $hour < 15)       $visitCounts[0]++;
            elseif ($hour >= 15 && $hour < 21)  $visitCounts[1]++;
            elseif ($hour >= 21)                $visitCounts[2]++;
            else                                $visitCounts[3]++;
        }

        // 3. Čo ľudia hľadajú — destinácie zo search results (nie len kliknuté)
        $searchedDestinations = DestinationView::select('destination_id', DB::raw('COUNT(*) as views_count'))
            ->with('destination')
            ->groupBy('destination_id')
            ->orderByDesc('views_count')
            ->get();

        // 4. Preferencie návštevníkov
        $searches   = Search::all();
        $typeCounts = [];
        $tempCounts = ['hot' => 0, 'warm' => 0, 'pleasant' => 0, 'any' => 0];

        $typeLabels = [
            'beach'      => 'More a pláž',
            'mountains'  => 'Hory a príroda',
            'historical' => 'Historické mestá',
            'city'       => 'Mestský výlet',
            'adventure'  => 'Aktivity a dobrodružstvo',
        ];

        foreach ($searches as $s) {
            foreach ((array) $s->types as $type) {
                $label = $typeLabels[$type] ?? $type;
                $typeCounts[$label] = ($typeCounts[$label] ?? 0) + 1;
            }
            if (isset($tempCounts[$s->temperature_pref])) {
                $tempCounts[$s->temperature_pref]++;
            }
        }

        return view('statistics.index', compact(
            'totalVisits', 'uniqueVisits',
            'timeSlots', 'visitCounts',
            'searchedDestinations',
            'typeCounts', 'tempCounts'
        ));
    }
}
