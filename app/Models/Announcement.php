<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'date',
        'is_pinned' => 'boolean',
        'is_published' => 'boolean',
    ];

    public const TYPES = [
        'genel' => 'Genel Duyuru',
        'deneme' => 'Deneme Sınavı',
        'kayit' => 'Kayıt',
        'etkinlik' => 'Etkinlik',
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
