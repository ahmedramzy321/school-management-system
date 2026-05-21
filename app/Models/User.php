<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name','email','password','phone','avatar','is_active','last_login_at'];
    protected $hidden   = ['password','remember_token'];
    protected $casts    = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'is_active'         => 'boolean',
        'password'          => 'hashed',
    ];

    public function roles()        { return $this->belongsToMany(Role::class, 'role_user'); }
    public function notifications(){ return $this->hasMany(Notification::class); }
    public function activities()   { return $this->hasMany(Activity::class); }
    public function queryLogs()    { return $this->hasMany(QueryLog::class); }

    public function hasRole(string $name): bool
    {
        return $this->roles()->where('name', $name)->exists();
    }

    public function hasPermission(string $name): bool
    {
        return $this->roles()->whereHas('permissions', fn($q) => $q->where('name', $name))->exists();
    }
}
