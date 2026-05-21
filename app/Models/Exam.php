<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['subject_id', 'title', 'exam_date', 'total_marks', 'pass_marks', 'type'];

    protected $casts = ['exam_date'=>'datetime'];
    public function subject() { return $this->belongsTo(Subject::class); }
    public function results() { return $this->hasMany(ExamResult::class); }
}