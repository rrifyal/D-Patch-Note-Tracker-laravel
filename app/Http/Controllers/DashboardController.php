<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameChange;
use App\Models\PatchNote;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $categoryRows = GameChange::query()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categories = array_fill_keys(GameChange::CATEGORIES, 0);
        foreach ($categoryRows as $category => $total) {
            if (array_key_exists($category, $categories)) {
                $categories[$category] = (int) $total;
            }
        }

        $stats = [
            'games' => Game::count(),
            'patch_notes' => PatchNote::count(),
            'changes' => GameChange::count(),
            'categories' => $categories,
        ];

        $latestNotes = PatchNote::query()
            ->with(['game', 'changes'])
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $games = Game::query()
            ->withCount('patchNotes')
            ->orderBy('name')
            ->get();

        return view('dashboard', [
            'stats' => $stats,
            'latestNotes' => $latestNotes,
            'games' => $games,
        ]);
    }
}
