<?php

// app/Http/Requests/ArticleRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAuthor();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published,scheduled',
            'published_at' => 'nullable|date|after_or_equal:now',
            'seo_meta' => 'nullable|array',
            'seo_meta.title' => 'nullable|string|max:60',
            'seo_meta.description' => 'nullable|string|max:160',
            'seo_meta.keywords' => 'nullable|string|max:255',
            'is_premium' => 'nullable|boolean',
        ];

        // If updating, make slug validation unique except for current article
        if ($this->article) {
            $rules['slug'] = 'nullable|string|max:255|unique:articles,slug,' . $this->article->id;
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The article title is required.',
            'content.required' => 'The article content is required.',
            'category_id.required' => 'Please select a category for your article.',
            'category_id.exists' => 'The selected category is invalid.',
            'featured_image.image' => 'The featured image must be an image file.',
            'featured_image.max' => 'The featured image may not be larger than 2MB.',
            'published_at.after_or_equal' => 'The publish date cannot be in the past.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->status === 'published' && !$this->published_at) {
            $this->merge([
                'published_at' => now(),
            ]);
        }
    }
}