<?php

namespace App\Interfaces;

interface BookingRepositoryInterface extends BaseRepositoryInterface
{
    public function findByCode(string $code): mixed;
    public function getByUser(string $userId, array $filters = [], int $perPage = 15);
    public function getByService(string $serviceId, array $filters = [], int $perPage = 15);
    public function updateStatus(string $id, string $status): bool;
    public function getUpcomingBookings(int $limit = 5);
    public function getStatistics(): array;
}
