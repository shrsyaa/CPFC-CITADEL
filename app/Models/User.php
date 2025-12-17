<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;  // ← WAJIB

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // ← WAJIB ADA HasApiTokens

    protected $primaryKey = 'user_id';  
    public $incrementing = true;
    protected $keyType = 'int'; 

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'password',
        'photo',
        'role_id'
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
