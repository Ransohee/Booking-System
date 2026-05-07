<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email): mixed
    {
        return $this->model->where('email', $email)->first();
    }

    public function updateProfile(string $id, array $data): mixed
    {
        return $this->update($id, $data);
    }

    public function assignRole(string $id, string $role): void
    {
        $user = $this->findOrFail($id);
        $user->assignRole($role);
    }

    public function revokeRole(string $id, string $role): void
    {
        $user = $this->findOrFail($id);
        $user->removeRole($role);
    }

    public function syncRoles(string $id, array $roles): void
    {
        $user = $this->findOrFail($id);
        $user->syncRoles($roles);
    }
}
