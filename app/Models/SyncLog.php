<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    use HasFactory;

    protected $fillable = ['entity', 'direction', 'records_processed', 'status', 'started_at', 'finished_at', 'message'];

    protected $casts = ['started_at'=>'datetime','finished_at'=>'datetime'];
}