<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patch_note_id')->constrained()->cascadeOnDelete();
            $table->string('category', 20);
            $table->string('title')->nullable();
            $table->text('description');
            $table->timestamps();

            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_changes');
    }
};
