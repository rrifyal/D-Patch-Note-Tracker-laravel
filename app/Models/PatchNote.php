<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatchNote extends Model
{
    protected $fillable = [
        'game_id',
        'version',
        'title',
        'release_date',
        'summary',
        'content',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Game, $this>
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * @return HasMany<GameChange, $this>
     */
    public function changes(): HasMany
    {
        return $this->hasMany(GameChange::class);
    }

    /**
     * Jumlah perubahan per kategori. Memakai relasi `changes` yang sudah
     * di-eager-load bila tersedia agar tidak menembak query berulang.
     *
     * @return array<string, int>
     */
    public function changeCounts(): array
    {
        $counts = array_fill_keys(GameChange::CATEGORIES, 0);

        foreach ($this->changes as $change) {
            if (isset($counts[$change->category])) {
                $counts[$change->category]++;
            }
        }

        return $counts;
    }
}
