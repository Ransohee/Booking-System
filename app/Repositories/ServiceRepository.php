<?php

namespace App\Repositories;

use App\Interfaces\ServiceRepositoryInterface;
use App\Models\Service;

class ServiceRepository extends BaseRepository implements ServiceRepositoryInterface
{
    public function __construct(Service $model)
    {
        parent::__construct($model);
    }

    public function getActive(int $perPage = 15)
    {
        return $this->model->active()->paginate($perPage);
    }

    public function findByCategory(string $category, int $perPage = 15)
    {
        return $this->model->where('category', $category)->paginate($perPage);
    }
}
