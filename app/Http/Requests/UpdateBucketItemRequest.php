<?php

namespace App\Http\Requests;

class UpdateBucketItemRequest extends StoreBucketItemRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('item')) ?? false;
    }
}
