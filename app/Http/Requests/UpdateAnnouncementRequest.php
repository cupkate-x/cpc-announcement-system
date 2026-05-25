<?php

namespace App\Http\Requests;

use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only the owner (or any authenticated user — adjust policy as needed)
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title'          => ['required', 'string', 'min:5', 'max:255'],
            'content'        => ['required', 'string', 'min:20'],
            'category'       => ['required', 'string', 'in:' . implode(',', Announcement::$categories)],
            'is_highlighted' => ['nullable', 'boolean'],
            'published_at'   => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'The announcement title is required.',
            'title.min'         => 'The title must be at least 5 characters.',
            'content.required'  => 'Please provide content for this announcement.',
            'content.min'       => 'The content must be at least 20 characters.',
            'category.required' => 'Please select a category.',
            'category.in'       => 'The selected category is invalid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_highlighted' => $this->boolean('is_highlighted'),
        ]);
    }
}
