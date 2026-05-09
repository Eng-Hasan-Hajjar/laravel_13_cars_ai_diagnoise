<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;  // ← هذا كان ناقصاً

class User extends Authenticatable
{
    use HasFactory, Notifiable;  // ← أضفنا Notifiable هنا

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
        ];
    }

    public function diagnosisLogs()
    {
        return $this->hasMany(DiagnosisLog::class);
    }
}