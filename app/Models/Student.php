<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'academic_year_id', 'section_id', 'student_code', 'national_id', 'date_of_birth', 'gender', 'address', 'enrollment_date'];

    public function user() { return $this->belongsTo(User::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function section() { return $this->belongsTo(Section::class); }
    public function subjects() { return $this->belongsToMany(Subject::class, 'subject_student'); }
    public function parents() { return $this->belongsToMany(ParentModel::class, 'student_parent', 'student_id', 'parent_id'); }
    public function attendance() { return $this->hasMany(Attendance::class); }
    public function examResults() { return $this->hasMany(ExamResult::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
}