<?php

namespace App\Http\Requests;

use App\Enums\Category;
use App\Enums\ItemStatus;
use App\Enums\Visibility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBucketItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', Rule::enum(Category::class)],
            'status' => ['sometimes', Rule::in([ItemStatus::Dreaming->value, ItemStatus::Planned->value])],
            'visibility' => ['required', Rule::enum(Visibility::class)],
            'location' => ['nullable', 'string', 'max:120'],
            'target_date' => ['nullable', 'date'],
            'budget_target' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'budget_saved' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'note_to_self' => ['nullable', 'string', 'max:1000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
