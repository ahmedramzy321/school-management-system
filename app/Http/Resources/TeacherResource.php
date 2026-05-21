<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'employee_code' => $this->employee_code,
            'specialization' => $this->specialization,
            'qualification' => $this->qualification,
            'salary' => $this->salary,
        ];
    }
}
