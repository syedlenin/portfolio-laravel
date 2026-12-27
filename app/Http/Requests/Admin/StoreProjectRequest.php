<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'category'         => 'required|string|max:100',
            'short_description'=> 'required|string|max:500',
            'description'      => 'required|string',
            'thumbnail'        => 'nullable|image|max:2048',
            'images.*'         => 'nullable|image|max:2048',
            'technologies'     => 'nullable|string',
            'features'         => 'nullable|string',
            'challenges'       => 'nullable|string',
            'solutions'        => 'nullable|string',
            'live_demo_url'    => 'nullable|url|max:255',
            'github_url'       => 'nullable|url|max:255',
            'is_featured'      => 'boolean',
            'is_published'     => 'boolean',
            'sort_order'       => 'integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'            => 'Project title is required.',
            'category.required'         => 'Please select a category.',
            'short_description.required'=> 'A short description is required.',
            'description.required'      => 'Full description is required.',
            'live_demo_url.url'         => 'Please provide a valid URL for the live demo.',
            'github_url.url'            => 'Please provide a valid GitHub URL.',
        ];
    }
}
