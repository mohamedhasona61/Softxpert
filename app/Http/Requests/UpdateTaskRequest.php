<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Auth;

class UpdateTaskRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        $user = Auth::user();
        if ($user->role === 'manager') {
            return [
                'title' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|nullable|string',
                'due_date' => 'sometimes|nullable|date',
                'assignee_id' => 'sometimes|nullable|exists:users,id',
                'status' => 'sometimes|required|in:pending,completed,canceled',
            ];
        } else {
            return [
                'status' => 'sometimes|required|in:pending,completed,canceled',
            ];
        }
    }
}
