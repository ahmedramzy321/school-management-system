<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class QueryLog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'connection', 'query', 'execution_time_ms', 'rows_returned', 'status', 'error'];

    public function user() { return $this->belongsTo(User::class); }
}