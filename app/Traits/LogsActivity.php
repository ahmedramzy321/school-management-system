<?php

namespace App\Traits;

use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        foreach (['created','updated','deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                Activity::create([
                    'user_id'     => Auth::id(),
                    'action'      => $event,
                    'module'      => class_basename($model),
                    'description' => "Record #{$model->id} {$event}",
                    'ip_address'  => request()?->ip(),
                ]);
            });
        }
    }
}
