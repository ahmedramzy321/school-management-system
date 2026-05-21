<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RunQueryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'sql' => ['required','string','min:6','max:10000'],
            'connection' => ['required','in:mysql,sqlsrv'],
        ];
    }
}
