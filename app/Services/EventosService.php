<?php

namespace App\Services;

use App\Interfaces\EventosInterface;

class EventosService
{
    protected EventosInterface $eventosRepository;

    public function __construct(EventosInterface $eventosRepository)
    {
        $this->eventosRepository = $eventosRepository;
    }

    public function getAll()
    {
        return $this->eventosRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->eventosRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->eventosRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->eventosRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->eventosRepository->delete($id);
    }

    public function findByUsuario(int $user_id)
    {
        return $this->eventosRepository->findByUsuario($user_id);
    }

    public function findByTitulo(string $titulo)
    {
        return $this->eventosRepository->findByTitulo($titulo);
    }

    public function findByDescripcion(string $descripcion)
    {
        return $this->eventosRepository->findByDescripcion($descripcion);
    }

    public function findByFecha(string $fecha_inicio, string $fecha_fin)
    {
        if ($fecha_inicio > $fecha_fin) {
            return [];
        }

        return $this->eventosRepository->findByFecha($fecha_inicio, $fecha_fin);
    }

    public function findByLugar(string $lugar)
    {
        return $this->eventosRepository->findByLugar($lugar);
    }

    public function findByCupo(int $cupo)
    {
        return $this->eventosRepository->findByCupo($cupo);
    }

    public function findByEstado(bool $estado)
    {
        return $this->eventosRepository->findByEstado($estado);
    }
}