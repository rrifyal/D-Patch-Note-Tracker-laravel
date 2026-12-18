<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'name',
        'genre',
        'developer',
        'description',
        'cover_url',
    ];

    /**
     * @return HasMany<PatchNote, $this>
     */
    public function patchNotes(): HasMany
    {
        return $this->hasMany(PatchNote::class);
    }
}
