<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes','required','string','max:255',Rule::unique('tasks')->ignore($this->task)],
            'description' => ['sometimes','nullable', 'string'],
            'status' => ['sometimes','required', Rule::in(['pending', 'in_progress', 'completed'])],
            'due_date' => ['sometimes','nullable', 'date'],
        ];
    }
}
