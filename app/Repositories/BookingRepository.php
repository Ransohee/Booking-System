<?php

namespace App\Repositories;

use App\Interfaces\BookingRepositoryInterface;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class BookingRepository extends BaseRepository implements BookingRepositoryInterface
{
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }

    public function findByCode(string $code): mixed
    {
        return $this->model->where('booking_code', $code)->first();
    }

    public function getByUser(string $userId, array $filters = [], int $perPage = 15)
    {
        $query = $this->model->forUser($userId);

        if (isset($filters['status'])) {
            $query->byStatus($filters['status']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function getByService(string $serviceId, array $filters = [], int $perPage = 15)
    {
        $query = $this->model->where('service_id', $serviceId);

        if (isset($filters['status'])) {
            $query->byStatus($filters['status']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function updateStatus(string $id, string $status): bool
    {
        $booking = $this->findOrFail($id);
        return $booking->update(['status' => $status]);
    }

    public function getUpcomingBookings(int $limit = 5)
    {
        return $this->model->where('booking_date', '>=', now()->toDateString())
            ->where('status', 'confirmed')
            ->with(['user', 'service'])
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->limit($limit)
            ->get();
    }

    public function getStatistics(): array
    {
        return [
            'total_bookings' => $this->model->count(),
            'pending_bookings' => $this->model->where('status', 'pending')->count(),
            'confirmed_bookings' => $this->model->where('status', 'confirmed')->count(),
            'completed_bookings' => $this->model->where('status', 'completed')->count(),
            'cancelled_bookings' => $this->model->where('status', 'cancelled')->count(),
        ];
    }
}
