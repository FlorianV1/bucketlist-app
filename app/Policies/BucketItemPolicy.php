<?php

namespace App\Policies;

use App\Enums\Visibility;
use App\Models\BucketItem;
use App\Models\User;

class BucketItemPolicy
{
    /**
     * Determine whether the user can view the item.
     */
    public function view(User $user, BucketItem $bucketItem): bool
    {
        return $user->id === $bucketItem->user_id
            || $bucketItem->visibility === Visibility::Public;
    }

    /**
     * Determine whether the user can update the item.
     */
    public function update(User $user, BucketItem $bucketItem): bool
    {
        return $user->id === $bucketItem->user_id;
    }

    /**
     * Determine whether the user can delete the item.
     */
    public function delete(User $user, BucketItem $bucketItem): bool
    {
        return $user->id === $bucketItem->user_id;
    }
}
