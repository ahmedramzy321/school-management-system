<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicYear extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'start_date', 'end_date', 'is_active', 'is_current', 'status'];

    protected $casts = ['start_date'=>'date','end_date'=>'date','is_active'=>'boolean','is_current'=>'boolean'];
    public function students()  { return $this->hasMany(Student::class); }
    public function subjects()  { return $this->hasMany(Subject::class); }
    public function classrooms(){ return $this->hasMany(Classroom::class); }
    public function enrollments(){ return $this->hasMany(Enrollment::class); }
}