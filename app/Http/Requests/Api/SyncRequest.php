<?php

namespace App\Http\Requests\Api;

use App\Enums\Category;
use App\Enums\ItemStatus;
use App\Enums\Visibility;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SyncRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'items' => ['sometimes', 'array', 'max:500'],
            'items.*.uuid' => ['required', 'uuid'],
            'items.*.title' => ['required', 'string', 'max:120'],
            'items.*.description' => ['nullable', 'string', 'max:2000'],
            'items.*.category' => ['required', Rule::enum(Category::class)],
            'items.*.status' => ['required', Rule::enum(ItemStatus::class)],
            'items.*.visibility' => ['required', Rule::enum(Visibility::class)],
            'items.*.location' => ['nullable', 'string', 'max:120'],
            'items.*.target_date' => ['nullable', 'date'],
            'items.*.budget_target' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'items.*.budget_saved' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'items.*.note_to_self' => ['nullable', 'string', 'max:1000'],
            'items.*.completed_at' => ['nullable', 'date'],
            'items.*.updated_at' => ['nullable', 'date'],
            'items.*.sort' => ['nullable', 'integer', 'min:0'],
            'items.*.milestones' => ['sometimes', 'array', 'max:50'],
            'items.*.milestones.*.uuid' => ['required', 'uuid'],
            'items.*.milestones.*.title' => ['required', 'string', 'max:120'],
            'items.*.milestones.*.is_done' => ['sometimes', 'boolean'],
            'items.*.milestones.*.sort' => ['sometimes', 'integer', 'min:0'],
            'items.*.memory' => ['nullable', 'array'],
            'items.*.memory.uuid' => ['sometimes', 'uuid'],
            'items.*.memory.story' => ['nullable', 'string', 'max:4000'],
            'items.*.memory.completed_on' => ['required_with:items.*.memory', 'date'],
            'deleted_uuids' => ['sometimes', 'array', 'max:500'],
            'deleted_uuids.*' => ['uuid'],
        ];
    }
}
