<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Права проверяет TaskPolicy в контроллере.
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(TaskStatus::class)],
            'priority' => ['required', Rule::enum(TaskPriority::class)],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Укажите название задачи.',
            'title.min' => 'Название должно содержать не менее :min символов.',
            'title.max' => 'Название не должно быть длиннее :max символов.',
            'description.max' => 'Описание не должно быть длиннее :max символов.',
            'status.required' => 'Выберите статус.',
            'status.enum' => 'Выбран недопустимый статус.',
            'priority.required' => 'Выберите приоритет.',
            'priority.enum' => 'Выбран недопустимый приоритет.',
            'due_date.date' => 'Укажите корректную дату.',
            'due_date.after_or_equal' => 'Срок не может быть в прошлом.',
        ];
    }
}
