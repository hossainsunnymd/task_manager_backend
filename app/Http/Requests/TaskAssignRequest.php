<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Models\Group;
use Illuminate\Foundation\Http\FormRequest;

class TaskAssignRequest extends ApiFormRequest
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
            'task_id' => 'required|exists:tasks,id',

            'assignee_type' => 'required|in:user,group',

            'assignee_id' => [
                'required',
                function ($attribute, $value, $fail) {
                    $type = request('assignee_type');

                    if ($type === 'user' && !User::where('id', $value)->exists()) {
                        return $fail('The selected assignee_id is not a valid user.');
                    }

                    if ($type === 'group' && !Group::where('id', $value)->exists()) {
                        return $fail('The selected assignee_id is not a valid group.');
                    }
                },
            ],
        ];


    }
}
