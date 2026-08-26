<?php

namespace App\Models;

use App\Enums\Category;
use App\Enums\ItemStatus;
use App\Enums\Visibility;
use Database\Factories\BucketItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'uuid',
    'title',
    'description',
    'category',
    'status',
    'visibility',
    'cover_image',
    'location',
    'target_date',
    'budget_target',
    'budget_saved',
    'note_to_self',
    'completed_at',
    'sort',
])]
class BucketItem extends Model
{
    /** @use HasFactory<BucketItemFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (BucketItem $item): void {
            $item->uuid ??= (string) Str::uuid7();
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
            'category' => Category::class,
            'status' => ItemStatus::class,
            'visibility' => Visibility::class,
            'target_date' => 'date',
            'completed_at' => 'datetime',
            'budget_target' => 'decimal:2',
            'budget_saved' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasOne<Memory, $this>
     */
    public function memory(): HasOne
    {
        return $this->hasOne(Memory::class);
    }

    /**
     * @return HasMany<Milestone, $this>
     */
    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class)->orderBy('sort');
    }

    /**
     * @return HasMany<Milestone, $this>
     */
    public function doneMilestones(): HasMany
    {
        return $this->hasMany(Milestone::class)->where('is_done', true);
    }

    #[Scope]
    protected function publiclyVisible(Builder $query): Builder
    {
        return $query->where('visibility', Visibility::Public);
    }

    #[Scope]
    protected function completed(Builder $query): Builder
    {
        return $query->where('status', ItemStatus::Completed);
    }

    public function isCompleted(): bool
    {
        return $this->status === ItemStatus::Completed;
    }
}
