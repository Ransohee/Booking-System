<?php

namespace App\Interfaces;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email): mixed;
    public function updateProfile(string $id, array $data): mixed;
    public function assignRole(string $id, string $role): void;
    public function revokeRole(string $id, string $role): void;
    public function syncRoles(string $id, array $roles): void;
}
