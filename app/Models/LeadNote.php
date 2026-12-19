<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadNote extends Model
{
    public const KINDS = ['note', 'status_change'];

    protected $fillable = ['test_drive_id', 'user_id', 'kind', 'body'];

    public function testDrive(): BelongsTo
    {
        return $this->belongsTo(TestDrive::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
