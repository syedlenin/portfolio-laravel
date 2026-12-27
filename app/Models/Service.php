<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'full_description', 'icon',
        'color', 'features', 'price_range', 'starting_price', 'price_unit',
        'is_featured', 'is_published', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'is_active' => 'boolean',
        'starting_price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($s) => $s->slug = $s->slug ?: Str::slug($s->title));
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
