<?php

namespace App\Services;

<<<<<<< HEAD
use App\Interfaces\EventosInterface;
=======
use App\Interfases\EventoInterface;

>>>>>>> f727d9cc8915d59a3d280b05749a0f12ecefe0ea

class EventosService
{
    protected EventosInterface $eventosRepository;

    public function __construct(EventosInterface $eventosRepository)
    {
        $this->eventosRepository = $eventosRepository;
    }

<<<<<<< HEAD
    public function getAll()
    {
        return $this->eventosRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->eventosRepository->getById($id);
=======
    public function getAll(){
        return $this->eventosRepository->getAll();  
    }

    public function getById(int $id){
        return $this->eventosRepository->getById($id);  
>>>>>>> f727d9cc8915d59a3d280b05749a0f12ecefe0ea
    }

    public function create(array $data)
    {
<<<<<<< HEAD
        return $this->eventosRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->eventosRepository->update($id, $data);
    }

=======
        return $this->eventosRepository->create($data); 
    }

    public function update(int $id, array $data)
     {
        return $this->eventosRepository->update($id, $data);
     }
    
>>>>>>> f727d9cc8915d59a3d280b05749a0f12ecefe0ea
    public function delete(int $id)
    {
        return $this->eventosRepository->delete($id);
    }

<<<<<<< HEAD
    public function findByUsuario(int $user_id)
    {
        return $this->eventosRepository->findByUsuario($user_id);
    }

    public function findByTitulo(string $titulo)
=======
    public function findByTitulo(varchar $titulo)
>>>>>>> f727d9cc8915d59a3d280b05749a0f12ecefe0ea
    {
        return $this->eventosRepository->findByTitulo($titulo);
    }

<<<<<<< HEAD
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
=======
    public function findByDescripcion(text $descripcion)
    {
        return $this->eventosRepository->findByDescripcion($descripcion);
    }
    public function findByFecha(carbon $fecha_inicio, carbon $fecha_fin)
    {
        if($fecha_inicio<$fecha_fin)
        {
            return false;
        }
        return $this->eventosRepository->findByFecha($fecha_inicio, $fecha_fin);
    }

    public function findByLugar(varchar $lugar)
    {
        return $this->eventosRepository->findByLugar($lugar);
    }
    public function findByCupo(varchar $cupo)
    {
        return $this->eventosRepository->findByCupo($cupo);
    }
    public function findByEstado(varchar $estado)
>>>>>>> f727d9cc8915d59a3d280b05749a0f12ecefe0ea
    {
        return $this->eventosRepository->findByEstado($estado);
    }
}