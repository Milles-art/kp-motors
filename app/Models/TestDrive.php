<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestDrive extends Model
{
    public const STATUSES = ['new', 'contacted', 'scheduled', 'completed', 'lost'];

    public const TIME_SLOTS = ['morning', 'afternoon', 'evening'];

    public const TIMELINES = ['now', '1_3_months', '3_6_months', 'exploring'];

    public const FLEET_SIZES = ['1', '2_5', '6_20', '20_plus'];

    protected $fillable = [
        'vehicle_id',
        'use_type',
        'timeline',
        'company_name',
        'fleet_size',
        'business_use',
        'preferred_date',
        'time_slot',
        'full_name',
        'phone',
        'email',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function leadNotes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->latest();
    }
}
