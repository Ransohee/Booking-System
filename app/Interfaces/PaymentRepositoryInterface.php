<?php

namespace App\Interfaces;

interface PaymentRepositoryInterface extends BaseRepositoryInterface
{
    public function findByBookingId(string $bookingId): mixed;
    public function updateStatus(string $id, string $status): bool;
    public function getRevenueStatistics(): array;
}
