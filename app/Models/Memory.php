<?php

namespace App\Models;

use Database\Factories\MemoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['uuid', 'story', 'completed_on', 'photos'])]
class Memory extends Model
{
    /** @use HasFactory<MemoryFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Memory $memory): void {
            $memory->uuid ??= (string) Str::uuid7();
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'completed_on' => 'date',
            'photos' => 'array',
        ];
    }

    /**
     * @return BelongsTo<BucketItem, $this>
     */
    public function bucketItem(): BelongsTo
    {
        return $this->belongsTo(BucketItem::class);
    }
}
