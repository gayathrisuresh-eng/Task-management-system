<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $category = $this->route('category');

        // Edit-ku mattum: own category-aa nu check. Create-ku $category null.
        return $category ? $this->user()->can('update', $category) : true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('name')) {
            $this->merge(['name' => trim((string) $this->input('name'))]);
        }
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => [
                'required',
                'string',
                'max:40',
                Rule::unique('categories', 'name')
                    ->where('user_id', $this->user()->id)
                    ->ignore($category?->id),
            ],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Category name venum.',
            'name.max'      => 'Name 40 characters-ku mela irukka koodadhu.',
            'name.unique'   => 'Indha peyar-la category already irukku.',
            'color.required' => 'Oru color select pannunga.',
            'color.regex'    => 'Color format sariyaana illa.',
        ];
    }
}