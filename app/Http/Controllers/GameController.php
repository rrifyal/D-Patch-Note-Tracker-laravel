<?php

namespace App\Http\Controllers;

use App\Http\Requests\GameRequest;
use App\Models\Game;
use App\Models\GameChange;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $games = Game::query()
            ->withCount('patchNotes')
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function ($inner) use ($term): void {
                    $inner->where('name', 'like', $term)
                        ->orWhere('genre', 'like', $term)
                        ->orWhere('developer', 'like', $term);
                });
            })
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        return view('games.index', [
            'games' => $games,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('games.create', [
            'game' => new Game(),
        ]);
    }

    public function store(GameRequest $request): RedirectResponse
    {
        $game = Game::create($request->validated());

        return redirect()
            ->route('games.show', $game)
            ->with('success', "Game \"{$game->name}\" berhasil ditambahkan.");
    }

    public function show(Game $game): View
    {
        $game->load([
            'patchNotes' => fn ($query) => $query->with('changes')->orderByDesc('release_date')->orderByDesc('id'),
        ]);

        $categoryCounts = array_fill_keys(GameChange::CATEGORIES, 0);
        $changeTotal = 0;

        foreach ($game->patchNotes as $note) {
            foreach ($note->changes as $change) {
                $changeTotal++;

                if (isset($categoryCounts[$change->category])) {
                    $categoryCounts[$change->category]++;
                }
            }
        }

        return view('games.show', [
            'game' => $game,
            'categoryCounts' => $categoryCounts,
            'changeTotal' => $changeTotal,
        ]);
    }

    public function edit(Game $game): View
    {
        return view('games.edit', [
            'game' => $game,
        ]);
    }

    public function update(GameRequest $request, Game $game): RedirectResponse
    {
        $game->update($request->validated());

        return redirect()
            ->route('games.show', $game)
            ->with('success', "Game \"{$game->name}\" berhasil diperbarui.");
    }

    public function destroy(Game $game): RedirectResponse
    {
        $name = $game->name;
        $game->delete();

        return redirect()
            ->route('games.index')
            ->with('success', "Game \"{$name}\" berhasil dihapus.");
    }
}
