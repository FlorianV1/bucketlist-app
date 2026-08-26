<?php

namespace App\Models;

use App\Enums\Category;
use Database\Factories\DiscoverItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'category', 'rarity_note', 'season_note', 'is_featured', 'sort'])]
class DiscoverItem extends Model
{
    /** @use HasFactory<DiscoverItemFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => Category::class,
            'is_featured' => 'boolean',
        ];
    }
}
