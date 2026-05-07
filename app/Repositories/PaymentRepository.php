<?php

namespace App\Repositories;

use App\Interfaces\PaymentRepositoryInterface;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentRepository extends BaseRepository implements PaymentRepositoryInterface
{
    public function __construct(Payment $model)
    {
        parent::__construct($model);
    }

    public function findByBookingId(string $bookingId): mixed
    {
        return $this->model->where('booking_id', $bookingId)->first();
    }

    public function updateStatus(string $id, string $status): bool
    {
        $payment = $this->findOrFail($id);
        $data = ['status' => $status];
        
        if ($status === 'paid') {
            $data['paid_at'] = now();
        }

        return $payment->update($data);
    }

    public function getRevenueStatistics(): array
    {
        return [
            'total_revenue' => $this->model->where('status', 'paid')->sum('amount'),
            'recent_payments' => $this->model->latest()->limit(5)->get(),
        ];
    }
}
