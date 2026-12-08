<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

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

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAnalyst(): bool
    {
        return $this->role === 'soc_analyst';
    }

    public function roleLabel(): string
    {
        return $this->isAdmin() ? 'Lead SOC (Admin)' : 'SOC Analyst';
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'assigned_to');
    }

    public function predictionLogs(): HasMany
    {
        return $this->hasMany(PredictionLog::class, 'user_id');
    }

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class, 'uploaded_by');
    }

    public function systemSettings(): HasMany
    {
        return $this->hasMany(SystemSetting::class, 'updated_by');
    }
}

