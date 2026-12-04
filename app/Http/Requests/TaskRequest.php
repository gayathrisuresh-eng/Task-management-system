<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $task = $this->route('task');

        return $task ? $this->user()->can('update', $task) : true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('title')) {
            $this->merge(['title' => trim((string) $this->input('title'))]);
        }
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $this->user()->id),
            ],
            'priority'    => ['required', Rule::in(array_keys(Task::PRIORITIES))],
            'status'      => ['required', Rule::in(array_keys(Task::STATUSES))],
            'due_date'    => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'     => 'Task title venum.',
            'title.max'          => 'Title 120 characters-ku mela irukka koodadhu.',
            'description.max'    => 'Description 1000 characters-ku mela irukka koodadhu.',
            'category_id.exists' => 'Indha category sariyaana illa.',
            'priority.in'        => 'Priority sariyaana illa.',
            'status.in'          => 'Status sariyaana illa.',
            'due_date.date'      => 'Date format sariyaana illa.',
        ];
    }
}