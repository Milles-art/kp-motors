<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'kicker',
        'description',
        'long_description',
        'category',
        'price_tzs',
        'points',
        'image',
        'panel',
        'panel_text',
        'highlights',
        'specs',
        'charging',
        'use_cases',
        'ownership',
        'reliability',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'array',
            'highlights' => 'array',
            'specs' => 'array',
            'charging' => 'array',
            'use_cases' => 'array',
            'ownership' => 'array',
            'reliability' => 'array',
            'price_tzs' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function testDrives(): HasMany
    {
        return $this->hasMany(TestDrive::class);
    }

    public function stories(): HasMany
    {
        return $this->hasMany(DriverStory::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getPriceLabelAttribute(): string
    {
        return $this->price_tzs === null
            ? 'Price on request'
            : 'TZS '.number_format($this->price_tzs);
    }
}
