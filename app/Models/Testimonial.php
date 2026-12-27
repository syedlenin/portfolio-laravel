<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name', 'client_position', 'client_company', 'client_avatar',
        'content', 'rating', 'project_name', 'is_featured', 'is_published', 'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function getAvatarUrlAttribute(): string
    {
        if ($this->client_avatar) {
            return str_starts_with($this->client_avatar, 'http')
                ? $this->client_avatar
                : asset('storage/' . $this->client_avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->client_name) . '&background=6366f1&color=fff';
    }

    public function getStarsAttribute(): string
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
