<?php

namespace App\Repositories;

use App\Interfaces\RoleInterface;
use App\Models\Role;

class RoleRepository implements RoleInterface
{
    public function getAll()
    {
        return Role::all();
    }

    public function getById(int $id)
    {
        return Role::find($id);
    }

    public function create(array $data)
    {
        return Role::create($data);
    }

    public function update(int $id, array $data)
    {
        $role = Role::find($id);

        if (!$role) {
            return null;
        }

        $role->update($data);
        return $role;
    }

    public function delete(int $id)
    {
        return Role::destroy($id);
    }
}