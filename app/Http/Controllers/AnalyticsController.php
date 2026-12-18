<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameChange;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    private const MONTH_NAMES = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    public function index(): View
    {
        $games = Game::query()
            ->with(['patchNotes.changes'])
            ->orderBy('name')
            ->get();

        $categoryKeys = GameChange::CATEGORIES;
        $byCategory = array_fill_keys($categoryKeys, 0);
        $series = [];

        foreach ($categoryKeys as $key) {
            $series[$key] = [
                'key' => $key,
                'label' => GameChange::LABELS[$key],
                'values' => [],
            ];
        }

        $notesByGame = [];
        $monthly = [];
        $totalNotes = 0;
        $totalChanges = 0;

        foreach ($games as $game) {
            $notes = $game->patchNotes;
            $notesByGame[] = $notes->count();

            foreach ($categoryKeys as $key) {
                $series[$key]['values'][] = 0;
            }

            $gameIndex = count($notesByGame) - 1;

            foreach ($notes as $note) {
                $totalNotes++;

                $monthKey = $note->release_date?->format('Y-m') ?? '0000-00';
                $monthly[$monthKey] = ($monthly[$monthKey] ?? 0) + 1;

                foreach ($note->changes as $change) {
                    $totalChanges++;

                    if (isset($byCategory[$change->category])) {
                        $byCategory[$change->category]++;
                    }

                    if (isset($series[$change->category])) {
                        $series[$change->category]['values'][$gameIndex]++;
                    }
                }
            }
        }

        ksort($monthly);

        $activityLabels = [];
        foreach (array_keys($monthly) as $monthKey) {
            $activityLabels[] = $this->formatMonth((string) $monthKey);
        }

        $categoryLabels = [];
        foreach ($categoryKeys as $key) {
            $categoryLabels[] = GameChange::LABELS[$key];
        }

        $analytics = [
            'totals' => [
                'games' => $games->count(),
                'patch_notes' => $totalNotes,
                'changes' => $totalChanges,
                'average' => $totalNotes > 0 ? round($totalChanges / $totalNotes, 1) : 0.0,
            ],
            'byCategory' => [
                'keys' => $categoryKeys,
                'labels' => $categoryLabels,
                'values' => array_values($byCategory),
            ],
            'notesByGame' => [
                'labels' => $games->pluck('name')->all(),
                'values' => $notesByGame,
            ],
            'categoryByGame' => [
                'labels' => $games->pluck('name')->all(),
                'series' => array_values($series),
            ],
            'activity' => [
                'labels' => $activityLabels,
                'values' => array_values($monthly),
            ],
        ];

        return view('analytics', [
            'analytics' => $analytics,
        ]);
    }

    private function formatMonth(string $monthKey): string
    {
        if (! preg_match('/^(\d{4})-(\d{2})$/', $monthKey, $matches)) {
            return $monthKey;
        }

        $year = (int) $matches[1];
        $month = (int) $matches[2];

        return (self::MONTH_NAMES[$month] ?? $matches[2]).' '.$year;
    }
}
