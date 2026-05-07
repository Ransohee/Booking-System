<?php

namespace App\Models;

use App\Enums\ServiceStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $keyType   = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'status',
        'category',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price'  => 'decimal:2',
            'status' => ServiceStatus::class,
        ];
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', ServiceStatus::ACTIVE);
    }

    // ─── Relationships ──────────────────────────────────────────────────────────

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
