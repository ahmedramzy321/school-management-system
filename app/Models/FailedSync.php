<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FailedSync extends Model
{
    use HasFactory;

    protected $fillable = ['entity', 'payload', 'error', 'attempts'];

    protected $casts = ['payload'=>'array'];
}