<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubjectRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'academic_year_id' => ['required','exists:academic_years,id'],
            'code' => ['required','string','max:20'],
            'name' => ['required','string','max:120'],
            'description' => ['nullable','string'],
            'credits' => ['required','integer','min:1','max:10'],
        ];
    }
}
