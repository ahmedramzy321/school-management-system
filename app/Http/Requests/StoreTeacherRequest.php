<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeacherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id' => ['required','exists:users,id'],
            'employee_code' => ['required','string','max:50','unique:teachers,employee_code'],
            'national_id' => ['required','string','max:50','unique:teachers,national_id'],
            'specialization' => ['nullable','string','max:120'],
            'qualification' => ['nullable','string','max:120'],
            'salary' => ['required','numeric','min:0'],
            'hired_at' => ['nullable','date'],
        ];
    }
}
