<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'held_at' => 'datetime',
        'registration_open' => 'boolean',
    ];

    public const TYPES = [
        'lgs' => 'LGS Denemesi',
        'tyt' => 'TYT Denemesi',
        'ayt' => 'AYT Denemesi',
        'yks' => 'YKS Denemesi',
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('held_at', '>=', now()->startOfDay())->orderBy('held_at');
    }
}
