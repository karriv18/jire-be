<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SprintRequest extends FormRequest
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
            'name' => 'required|string|max:255', 
            'description' => 'required|string', 
            'status' => 'required|string|max:255', 
            'title' => 'required|string|max:255', 
            'is_active' => 'boolean', 
            'start_date' => 'required|date', 
            'expiration_date' => 'required|date', 
            'project_id' => 'required|int', 
        ];
    }
}
