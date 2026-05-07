<?php

namespace App\Interfaces;

interface BaseRepositoryInterface
{
    public function all(array $filters = [], int $perPage = 15);
    public function find(string $id): mixed;
    public function findOrFail(string $id): mixed;
    public function create(array $data): mixed;
    public function update(string $id, array $data): mixed;
    public function delete(string $id): bool;
}
