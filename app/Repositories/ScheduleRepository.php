<?php

namespace App\Repositories;

use App\Interfaces\ScheduleRepositoryInterface;
use App\Models\Schedule;

class ScheduleRepository extends BaseRepository implements ScheduleRepositoryInterface
{
    public function __construct(Schedule $model)
    {
        parent::__construct($model);
    }

    public function getByService(string $serviceId)
    {
        return $this->model->where('service_id', $serviceId)->get();
    }

    public function getByServiceAndDay(string $serviceId, int $dayOfWeek)
    {
        return $this->model->where('service_id', $serviceId)
            ->where('day_of_week', $dayOfWeek)
            ->active()
            ->first();
    }
}
