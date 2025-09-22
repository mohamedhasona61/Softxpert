<?php

namespace App\Http\Requests;


class StoreTaskRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date,after_or_equal:today',
            'assignee_id' => 'required|exists:users,id',
        ];
    }
}
