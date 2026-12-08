<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PredictionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'dataset_id',
        'prediction',
        'is_attack',
        'attack_probability',
        'normal_probability',
        'threshold',
        'category',
        'specific_type',
        'severity',
        'raw_features',
    ];

    protected $casts = [
        'is_attack' => 'boolean',
        'attack_probability' => 'float',
        'normal_probability' => 'float',
        'threshold' => 'float',
        'raw_features' => 'array',
    ];

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'prediction_log_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class, 'dataset_id');
    }
}

