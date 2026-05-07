<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    use HasFactory, HasUuid;

    protected $keyType   = 'string';
    public $incrementing = false;

    protected $fillable = [
        'service_id',
        'day_of_week',
        'start_time',
        'end_time',
        'max_bookings',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week'  => 'integer',
            'max_bookings' => 'integer',
            'is_active'    => 'boolean',
        ];
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForDay($query, int $dayOfWeek)
    {
        return $query->where('day_of_week', $dayOfWeek);
    }

    // ─── Relationships ──────────────────────────────────────────────────────────

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
