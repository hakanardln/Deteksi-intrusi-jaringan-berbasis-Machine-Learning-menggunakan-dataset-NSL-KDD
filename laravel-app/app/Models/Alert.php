<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'prediction_log_id',
        'assigned_to',
        'alert_code',
        'protocol_type',
        'service',
        'flag',
        'src_bytes',
        'dst_bytes',
        'count',
        'attack_prob',
        'category',
        'specific_type',
        'severity',
        'status',
        'analyst_notes',
        'top_factors',
        'raw_features',
    ];

    protected $casts = [
        'attack_prob' => 'float',
        'src_bytes' => 'float',
        'dst_bytes' => 'float',
        'count' => 'float',
        'top_factors' => 'array',
        'raw_features' => 'array',
    ];

    public function predictionLog(): BelongsTo
    {
        return $this->belongsTo(PredictionLog::class, 'prediction_log_id');
    }

    public function analyst(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}

