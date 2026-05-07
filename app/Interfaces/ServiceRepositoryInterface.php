<?php

namespace App\Interfaces;

interface ServiceRepositoryInterface extends BaseRepositoryInterface
{
    public function getActive(int $perPage = 15);
    public function findByCategory(string $category, int $perPage = 15);
}
