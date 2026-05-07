<?php

namespace App\Interfaces;

interface ScheduleRepositoryInterface extends BaseRepositoryInterface
{
    public function getByService(string $serviceId);
    public function getByServiceAndDay(string $serviceId, int $dayOfWeek);
}
