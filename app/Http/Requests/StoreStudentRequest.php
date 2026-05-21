<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id' => ['required','exists:users,id'],
            'academic_year_id' => ['nullable','exists:academic_years,id'],
            'section_id' => ['nullable','exists:sections,id'],
            'student_code' => ['required','string','max:50','unique:students,student_code'],
            'national_id' => ['required','string','max:50','unique:students,national_id'],
            'date_of_birth' => ['nullable','date'],
            'gender' => ['nullable','in:male,female,other'],
            'address' => ['nullable','string','max:255'],
            'enrollment_date' => ['nullable','date'],
        ];
    }
}
