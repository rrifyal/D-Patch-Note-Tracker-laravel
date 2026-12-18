<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameChange extends Model
{
    public const CATEGORIES = ['buff', 'nerf', 'fix', 'fitur_baru'];

    public const LABELS = [
        'buff' => 'Buff',
        'nerf' => 'Nerf',
        'fix' => 'Fix',
        'fitur_baru' => 'Fitur Baru',
    ];

    protected $fillable = [
        'patch_note_id',
        'category',
        'title',
        'description',
    ];

    /**
     * @return BelongsTo<PatchNote, $this>
     */
    public function patchNote(): BelongsTo
    {
        return $this->belongsTo(PatchNote::class);
    }

    public function categoryLabel(): string
    {
        return self::LABELS[$this->category] ?? $this->category;
    }
}
