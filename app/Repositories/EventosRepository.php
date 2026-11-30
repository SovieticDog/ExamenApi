<?php

namespace App\Repositories;

use App\Interfaces\EventosInterface;
use App\Models\Eventos;

class EventosRepository extends BaseRepository implements EventosInterface
{
    public function __construct(Eventos $eventos)
    {
        parent::__construct($eventos);
    }

    public function findByUsuario(int $user_id)
    {
        return $this->model->where('user_id', $user_id)->get();
    }

    public function findByTitulo(string $titulo)
    {
        return $this->model->where('titulo', 'LIKE', "%{$titulo}%")->get();
    }

    public function findByDescripcion(string $descripcion)
    {
        return $this->model->where('descripcion', 'LIKE', "%{$descripcion}%")->get();
    }

    public function findByFecha(string $fecha_inicio, string $fecha_fin)
    {
        return $this->model
            ->whereBetween('fecha_inicio', [$fecha_inicio, $fecha_fin])
            ->get();
    }

    public function findByLugar(string $lugar)
    {
        return $this->model->where('lugar', 'LIKE', "%{$lugar}%")->get();
    }

    public function findByCupo(int $cupo)
    {
        return $this->model->where('cupo', $cupo)->get();
    }

    public function findByEstado(bool $estado)
    {
        return $this->model->where('estado', $estado)->get();
    }
}