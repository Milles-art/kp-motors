<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverStory extends Model
{
    protected $fillable = [
        'name',
        'role_or_company',
        'vehicle_id',
        'quote',
        'body',
        'photo_path',
        'published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function scopePublished($query)
    {
        return $query->where('published', true)->orderBy('sort_order');
    }
}
