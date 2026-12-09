<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function getCategories(): array
    {
        return [
            'wildlife' => 'Wildlife',
            'culture' => 'Culture',
            'adventure' => 'Adventure',
            'water_beach' => 'Water & Beach',
        ];
    }

    public static function getForAdminSelect(): array
    {
        try {
            return self::active()
                ->orderBy('category')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->groupBy('category')
                ->map(function ($items) {
                    return $items->pluck('name', 'id')->toArray();
                })
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Safely fetch active activities for the admin form.
     * Returns an empty array if the table doesn't exist yet
     * (e.g. migration hasn't been run on the server).
     */
    public static function safeList(): array
    {
        try {
            return self::active()
                ->orderBy('category')
                ->orderBy('sort_order')
                ->get(['id', 'name', 'slug', 'category'])
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
