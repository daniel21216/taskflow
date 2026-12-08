<?php

namespace App\Http\Requests;

class UpdateTaskRequest extends StoreTaskRequest
{
    public function rules(): array
    {
        // При редактировании старую просроченную дату оставлять можно.
        return array_merge(parent::rules(), [
            'due_date' => ['nullable', 'date'],
        ]);
    }
}
