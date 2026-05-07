<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $keyType   = 'string';
    public $incrementing = false;

    protected $fillable = [
        'booking_code',
        'user_id',
        'service_id',
        'booking_date',
        'start_time',
        'end_time',
        'status',
        'notes',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'status'       => BookingStatus::class,
            'total_price'  => 'decimal:2',
        ];
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeForUser($query, string $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByDate($query, string $date)
    {
        return $query->whereDate('booking_date', $date);
    }

    // ─── Relationships ──────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
