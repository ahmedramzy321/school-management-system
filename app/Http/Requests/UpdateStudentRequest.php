<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'academic_year_id' => ['nullable','exists:academic_years,id'],
            'section_id' => ['nullable','exists:sections,id'],
            'student_code' => ['sometimes','string','max:50'],
            'national_id' => ['sometimes','string','max:50'],
            'date_of_birth' => ['nullable','date'],
            'gender' => ['nullable','in:male,female,other'],
            'address' => ['nullable','string','max:255'],
        ];
    }
}
