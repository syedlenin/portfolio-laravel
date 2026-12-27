<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'short_description', 'full_description',
        'thumbnail', 'category', 'technologies', 'features',
        'challenges', 'solutions', 'live_demo_url', 'github_url',
        'is_featured', 'is_published', 'view_count', 'sort_order',
        'client_name', 'completion_date',
    ];

    protected $casts = [
        'technologies' => 'array',
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'completion_date' => 'date',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProjectImage::class)->where('is_primary', true);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('short_description', 'like', "%{$term}%")
              ->orWhere('full_description', 'like', "%{$term}%")
              ->orWhere('technologies', 'like', "%{$term}%");
        });
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return str_starts_with($this->thumbnail, 'http')
                ? $this->thumbnail
                : asset('storage/' . $this->thumbnail);
        }
        return asset('images/project-placeholder.jpg');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'laravel'      => 'Laravel',
            'php'          => 'PHP',
            'react'        => 'React',
            'vue'          => 'Vue.js',
            'ecommerce'    => 'E-Commerce',
            'hotel'        => 'Hotel Management',
            'erp'          => 'ERP System',
            'cybersecurity'=> 'Cyber Security',
            default        => 'Others',
        };
    }

    // ─── Mutators ─────────────────────────────────────────────────────────────

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });

        static::updating(function ($project) {
            if ($project->isDirty('title') && !$project->isDirty('slug')) {
                $project->slug = Str::slug($project->title);
            }
        });
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }
}
