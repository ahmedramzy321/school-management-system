<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'employee_code', 'national_id', 'specialization', 'qualification', 'salary', 'hired_at'];

    public function user() { return $this->belongsTo(User::class); }
    public function subjects() { return $this->belongsToMany(Subject::class, 'subject_teacher'); }
}