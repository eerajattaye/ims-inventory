<?php

namespace App\Traits;

use App\Models\Tag;
use Illuminate\Support\Str;

trait HasTags
{
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function syncTags(array $tagNames): void
    {
        $tagIds = collect($tagNames)->map(fn($name) => Tag::firstOrCreate(['name' => $name, 'slug' => Str::slug($name)])->id);
        $this->tags()->sync($tagIds);
    }
}
