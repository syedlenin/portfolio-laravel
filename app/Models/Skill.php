<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'category', 'percentage', 'level', 'icon', 'icon_class',
        'color', 'description', 'is_featured', 'sort_order',
    ];

    protected $casts = ['is_featured' => 'boolean'];

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Skills grouped by category, in a fixed display order.
     */
    public static function groupedByCategory($query = null)
    {
        $order = ['backend', 'frontend', 'database', 'devops', 'security', 'other'];

        return ($query ?? static::query())
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category')
            ->sortBy(function ($items, $category) use ($order) {
                $position = array_search($category, $order, true);
                return $position === false ? count($order) : $position;
            });
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'backend'  => 'Backend',
            'frontend' => 'Frontend',
            'database' => 'Database',
            'devops'   => 'DevOps',
            'security' => 'Security',
            default    => 'Other',
        };
    }
}
