<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'subject_id' => $this->subject_id,
            'title' => $this->title,
            'exam_date' => $this->exam_date,
            'total_marks' => $this->total_marks,
            'pass_marks' => $this->pass_marks,
            'type' => $this->type,
        ];
    }
}
