<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Newsletter extends Model
{
    protected $fillable = ['email', 'name', 'is_active', 'token', 'confirmed_at'];

    protected $casts = [
        'is_active' => 'boolean',
        'confirmed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($n) => $n->token = $n->token ?: Str::random(32));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNotNull('confirmed_at');
    }
}
