<?php

namespace App\Repositories;

use App\Interfaces\UsuarioInterface;
use App\Models\Usuario;

class UsuarioRepository extends BaseRepository implements UsuarioInterface
{
    public function __construct(Usuario $usuario)
    {
        parent::__construct($usuario);
    }

    public function findByName(string $name)
    {
        return $this->model->where('name', 'LIKE', "%{$name}%")->get();
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->get();
    }
}