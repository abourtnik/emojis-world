<?php

use App\Models\Emoji;
use Illuminate\Support\Str;
use Rappasoft\LaravelPatches\Patch;

class AddSlugAndDescriptionToEmojis extends Patch
{
    /**
     * Run the patch.
     */
    public function up(): void
    {
        Emoji::query()->whereNull('slug')->chunkById(1000, function ($emojis) {
            $rows = $emojis->map(fn (Emoji $emoji) => array_merge(
                $emoji->getAttributes(),
                ['slug' => Str::slug($emoji->name)],
            ))->all();

            Emoji::upsert($rows, ['id'], ['slug']);
        });
    }

    /**
     * Reverse the patch.
     */
    public function down(): void
    {
        Emoji::query()->update(['slug' => null, 'description' => null]);
    }
}
