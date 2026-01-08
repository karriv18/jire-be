<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
            //
            'title' => 'nullable|string', 
            'status' => 'required|string',
            'name' => 'required|string', 
            'story_points' => 'required|integer', 
            'description' => 'required|string',
            'comments' => 'nullable',
            'user_type' => 'required|string', 
            'employee_id' => 'required|integer', 
            'sprint_id' => 'required|integer'
        ];
    }
}
