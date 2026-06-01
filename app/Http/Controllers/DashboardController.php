<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Vote;
use App\Models\Voter;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalVoters = Voter::count();
        $totalCandidates = Candidate::count();
        $totalVotes = Vote::count();
        $totalElections = Election::count();
        $activeElections = Election::where('status', 'active')->count();
        $turnout = $totalVoters > 0 ? round(($totalVotes / $totalVoters) * 100) : 0;

        $candidates = Candidate::withCount('votes')->get();

        $elections = Election::withCount(['candidates', 'votes'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($e) => [
                'id' => $e->id,
                'title' => $e->title,
                'status' => $e->status,
                'candidates_count' => $e->candidates_count,
            ]);

        $votesByDay = Vote::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->take(7)
            ->get();

        $votesByDayLabels = $votesByDay->pluck('date')->map(fn ($d) => Carbon::parse($d)->format('D'))->values();
        $votesByDayCounts = $votesByDay->pluck('count')->values();

        $votesByElectionData = Election::withCount('votes')->get()->map(fn ($e) => [
            'name' => $e->title,
            'votes' => $e->votes_count,
        ]);

        $chartLine = json_encode([
            'type' => 'line',
            'data' => [
                'labels' => $votesByDayLabels,
                'datasets' => [[
                    'label' => 'Votes',
                    'data' => $votesByDayCounts,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59,130,246,0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                    'pointBackgroundColor' => '#3b82f6',
                    'pointRadius' => 4,
                ]],
            ],
            'options' => [
                'responsive' => true,
                'plugins' => ['legend' => ['display' => false]],
                'scales' => [
                    'y' => ['beginAtZero' => true, 'grid' => ['color' => 'rgba(59,130,246,0.06)']],
                    'x' => ['grid' => ['display' => false]],
                ],
            ],
        ]);

        $chartDoughnut = json_encode([
            'type' => 'doughnut',
            'data' => [
                'labels' => $votesByElectionData->pluck('name')->values(),
                'datasets' => [[
                    'data' => $votesByElectionData->pluck('votes')->values(),
                    'backgroundColor' => ['#3b82f6', '#60a5fa', '#93c5fd', '#2563eb', '#1d4ed8', '#1e40af'],
                    'borderWidth' => 0,
                ]],
            ],
            'options' => [
                'responsive' => true,
                'plugins' => [
                    'legend' => [
                        'position' => 'bottom',
                        'labels' => ['padding' => 12, 'usePointStyle' => true, 'pointStyle' => 'circle'],
                    ],
                ],
            ],
        ]);

        return view('dashboard', compact(
            'totalVoters', 'totalCandidates', 'totalVotes', 'totalElections',
            'activeElections', 'turnout', 'candidates', 'elections',
            'chartLine', 'chartDoughnut'
        ));
    }
}
