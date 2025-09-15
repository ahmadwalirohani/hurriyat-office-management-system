<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeCreateRequest extends FormRequest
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
            'department' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'grand_fa_name' => 'nullable|string|max:255',
            'original_address' => 'nullable|string',
            'current_address' => 'nullable|string',
            'dob' => 'nullable|date',
            'blood_group' => 'nullable|string|max:5',
            'national_id' => 'nullable|string|max:50',
            'nationality' => 'nullable|string|max:255',
            'militery_status' => 'nullable|string|max:255',
            'image' => 'nullable'.(request()->input('is_update') == 'true' ? '' : '|image|mimes:jpeg,png,jpg,gif,svg|max:2048'),
            'job_title' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric',
            'shift' => 'nullable|string|max:255',
            'contract_type' => 'nullable|string|max:255',
            'job_start_date' => 'nullable|date',
            'edu_description' => 'nullable|string',
            'edu_level' => 'nullable|string|max:255',
            'edu_field_of_study' => 'nullable|string|max:255',
            'edu_start_date' => 'nullable|date',
            'edu_end_date' => 'nullable|date',
            'facebook' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email'. (request()->input('is_update') == 'true' ? ',' . request()->input("id") . ',id' : ''),
            'mobile' => 'required|string|unique:employees,mobile'. (request()->input('is_update') == 'true' ? ',' . request()->input("id") . ',id' : ''),
            'twitter' => 'nullable|string|max:255',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file'//|mimes:pdf,doc,docx,jpg,png,jpeg|max:2048', // File validation for attachments
        ];
    }
}
