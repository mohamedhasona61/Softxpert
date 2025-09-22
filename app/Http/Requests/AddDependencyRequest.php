<?php

namespace App\Http\Requests;
class AddDependencyRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'dependency_task_id' => 'required|integer|exists:tasks,id',
        ];
    }
}
