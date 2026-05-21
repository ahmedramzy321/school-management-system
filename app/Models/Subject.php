<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['academic_year_id', 'code', 'name', 'description', 'credits'];

    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function teachers() { return $this->belongsToMany(Teacher::class, 'subject_teacher'); }
    public function students() { return $this->belongsToMany(Student::class, 'subject_student'); }
    public function exams() { return $this->hasMany(Exam::class); }
}