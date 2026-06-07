<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'subjects' => 'array',
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Program $program) {
            if (blank($program->slug)) {
                $program->slug = Str::slug($program->name);
            }
        });
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getLevelLabelAttribute(): string
    {
        return match ($this->level) {
            'lgs' => 'LGS Hazırlık',
            'yks' => 'YKS Hazırlık',
            'birebir' => 'Birebir Ders',
            'grup' => 'Grup Dersi',
            default => ucfirst($this->level),
        };
    }

    public function getAvailableSeatsAttribute(): int
    {
        return max(0, $this->capacity - $this->enrolled);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
