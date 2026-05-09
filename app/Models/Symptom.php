<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Symptom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'description',
        'category',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Categories for filtering
    public const CATEGORIES = [
        'engine'       => 'المحرك',
        'electrical'   => 'الكهرباء',
        'transmission' => 'ناقل الحركة',
        'brakes'       => 'الفرامل',
        'suspension'   => 'التعليق',
        'cooling'      => 'نظام التبريد',
        'fuel'         => 'نظام الوقود',
        'exhaust'      => 'العادم',
        'ac'           => 'التكييف',
        'general'      => 'عام',
    ];

    public function faults()
    {
        return $this->belongsToMany(Fault::class, 'fault_symptom')
                    ->withPivot('cf')
                    ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}