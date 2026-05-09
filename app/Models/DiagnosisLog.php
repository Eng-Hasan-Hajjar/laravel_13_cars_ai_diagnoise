<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiagnosisLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'selected_symptom_ids',
        'result',
        'top_fault_name',
        'top_cf',
        'session_id',
        'ip_address',
    ];

    protected $casts = [
        'selected_symptom_ids' => 'array',
        'result'               => 'array',
        'top_cf'               => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}