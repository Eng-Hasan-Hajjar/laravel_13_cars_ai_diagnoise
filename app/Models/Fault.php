<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fault extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'description',
        'description_ar',
        'repair_steps',
        'repair_steps_ar',
        'severity',
        'category',
        'avg_repair_cost_min',
        'avg_repair_cost_max',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'avg_repair_cost_min' => 'float',
        'avg_repair_cost_max' => 'float',
    ];

    public const SEVERITIES = [
        'low'      => ['label' => 'منخفض',    'color' => 'success'],
        'medium'   => ['label' => 'متوسط',    'color' => 'warning'],
        'high'     => ['label' => 'مرتفع',    'color' => 'danger'],
        'critical' => ['label' => 'حرج جداً', 'color' => 'dark'],
    ];

    public function symptoms()
    {
        return $this->belongsToMany(Symptom::class, 'fault_symptom')
                    ->withPivot('cf')
                    ->withTimestamps();
    }

    public function rules()
    {
        return $this->hasMany(Rule::class);
    }

    public function diagnosisLogs()
    {
        return $this->hasMany(DiagnosisLog::class, 'top_fault_name', 'name_ar');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getSeverityLabelAttribute(): string
    {
        return self::SEVERITIES[$this->severity]['label'] ?? $this->severity;
    }

    public function getSeverityColorAttribute(): string
    {
        return self::SEVERITIES[$this->severity]['color'] ?? 'secondary';
    }

    public function getRepairStepsArrayAttribute(): array
    {
        if (!$this->repair_steps_ar) return [];
        $decoded = json_decode($this->repair_steps_ar, true);
        return is_array($decoded) ? $decoded : explode("\n", $this->repair_steps_ar);
    }
}