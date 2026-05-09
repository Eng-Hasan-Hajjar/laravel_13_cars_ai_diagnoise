<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'condition_symptom_ids',
        'fault_id',
        'cf',
        'logic',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'condition_symptom_ids' => 'array',
        'cf'                   => 'float',
        'is_active'            => 'boolean',
    ];

    public function fault()
    {
        return $this->belongsTo(Fault::class);
    }

    public function symptoms()
    {
        return Symptom::whereIn('id', $this->condition_symptom_ids ?? [])->get();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Check if this rule fires given a set of selected symptom IDs.
     */
    public function fires(array $selectedSymptomIds): bool
    {
        $required = $this->condition_symptom_ids ?? [];

        if (empty($required)) return false;

        if ($this->logic === 'OR') {
            return !empty(array_intersect($required, $selectedSymptomIds));
        }

        // AND: all required symptoms must be present
        return empty(array_diff($required, $selectedSymptomIds));
    }
}