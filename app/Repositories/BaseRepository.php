<?php

namespace App\Repositories;

use App\Interfaces\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function all(array $filters = [], int $perPage = 15)
    {
        return $this->model->newQuery()->paginate($perPage);
    }

    public function find(string $id): mixed
    {
        return $this->model->find($id);
    }

    public function findOrFail(string $id): mixed
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): mixed
    {
        return $this->model->create($data);
    }

    public function update(string $id, array $data): mixed
    {
        $record = $this->findOrFail($id);
        $record->update($data);
        return $record;
    }

    public function delete(string $id): bool
    {
        $record = $this->findOrFail($id);
        return $record->delete();
    }
}
