<?php

namespace App\Http\Controllers;

use App\Http\Requests\PatchNoteRequest;
use App\Models\Game;
use App\Models\GameChange;
use App\Models\PatchNote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PatchNoteController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'game_id' => trim((string) $request->query('game_id', '')),
            'category' => trim((string) $request->query('category', '')),
        ];

        if (! in_array($filters['category'], GameChange::CATEGORIES, true)) {
            $filters['category'] = '';
        }

        if ($filters['game_id'] !== '' && ! ctype_digit($filters['game_id'])) {
            $filters['game_id'] = '';
        }

        $patchNotes = PatchNote::query()
            ->with(['game', 'changes'])
            ->withCount('changes')
            ->when($filters['search'] !== '', function ($query) use ($filters): void {
                $term = '%'.$filters['search'].'%';
                $query->where(function ($inner) use ($term): void {
                    $inner->where('version', 'like', $term)
                        ->orWhere('title', 'like', $term)
                        ->orWhere('summary', 'like', $term)
                        ->orWhere('content', 'like', $term);
                });
            })
            ->when($filters['game_id'] !== '', fn ($query) => $query->where('game_id', (int) $filters['game_id']))
            ->when($filters['category'] !== '', function ($query) use ($filters): void {
                $query->whereHas('changes', fn ($inner) => $inner->where('category', $filters['category']));
            })
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('patch-notes.index', [
            'patchNotes' => $patchNotes,
            'games' => Game::query()->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        $selectedGameId = (int) $request->query('game_id', 0);

        if ($selectedGameId > 0 && ! Game::query()->whereKey($selectedGameId)->exists()) {
            $selectedGameId = 0;
        }

        return view('patch-notes.create', [
            'patchNote' => new PatchNote(),
            'games' => Game::query()->orderBy('name')->get(),
            'selectedGameId' => $selectedGameId,
        ]);
    }

    public function store(PatchNoteRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $changes = $data['changes'] ?? [];
        unset($data['changes']);

        $patchNote = DB::transaction(function () use ($data, $changes): PatchNote {
            $note = PatchNote::create($data);

            foreach ($changes as $row) {
                $note->changes()->create($this->changePayload($row));
            }

            return $note;
        });

        return redirect()
            ->route('patch-notes.show', $patchNote)
            ->with('success', "Patch note versi {$patchNote->version} berhasil ditambahkan.");
    }

    public function show(PatchNote $patchNote): View
    {
        $patchNote->load([
            'game',
            'changes' => fn ($query) => $query->orderBy('id'),
        ]);

        $groupedChanges = [];

        foreach (GameChange::CATEGORIES as $category) {
            $items = $patchNote->changes->where('category', $category)->values();

            if ($items->isNotEmpty()) {
                $groupedChanges[$category] = $items;
            }
        }

        return view('patch-notes.show', [
            'patchNote' => $patchNote,
            'groupedChanges' => $groupedChanges,
            'counts' => $patchNote->changeCounts(),
        ]);
    }

    public function edit(PatchNote $patchNote): View
    {
        $patchNote->load([
            'changes' => fn ($query) => $query->orderBy('id'),
        ]);

        return view('patch-notes.edit', [
            'patchNote' => $patchNote,
            'games' => Game::query()->orderBy('name')->get(),
            'selectedGameId' => $patchNote->game_id,
        ]);
    }

    public function update(PatchNoteRequest $request, PatchNote $patchNote): RedirectResponse
    {
        $data = $request->validated();
        $changes = $data['changes'] ?? [];
        unset($data['changes']);

        DB::transaction(function () use ($patchNote, $data, $changes): void {
            $patchNote->update($data);
            $this->syncChanges($patchNote, $changes);
        });

        return redirect()
            ->route('patch-notes.show', $patchNote)
            ->with('success', "Patch note versi {$patchNote->version} berhasil diperbarui.");
    }

    public function destroy(PatchNote $patchNote): RedirectResponse
    {
        $version = $patchNote->version;
        $patchNote->delete();

        return redirect()
            ->route('patch-notes.index')
            ->with('success', "Patch note versi {$version} berhasil dihapus.");
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function changePayload(array $row): array
    {
        $title = trim((string) ($row['title'] ?? ''));

        return [
            'category' => $row['category'],
            'title' => $title === '' ? null : $title,
            'description' => trim((string) $row['description']),
        ];
    }

    /**
     * Sinkronkan daftar perubahan: item dengan id milik patch note ini
     * diperbarui, item baru dibuat, item lama yang tidak dikirim dihapus.
     *
     * @param  array<int|string, mixed>  $changes
     */
    private function syncChanges(PatchNote $patchNote, array $changes): void
    {
        $existing = $patchNote->changes()->get()->keyBy('id');
        $keptIds = [];

        foreach ($changes as $row) {
            if (! is_array($row)) {
                continue;
            }

            $payload = $this->changePayload($row);
            $id = isset($row['id']) && $row['id'] !== '' ? (int) $row['id'] : null;

            if ($id !== null && $existing->has($id) && ! in_array($id, $keptIds, true)) {
                $existing[$id]->update($payload);
                $keptIds[] = $id;
            } else {
                $created = $patchNote->changes()->create($payload);
                $keptIds[] = $created->id;
            }
        }

        if ($keptIds === []) {
            $patchNote->changes()->delete();
        } else {
            $patchNote->changes()->whereNotIn('id', $keptIds)->delete();
        }
    }
}
