<?php

namespace App\Interfaces;

interface EventosInterface extends BaseInterface
{
    public function findByUsuario(int $user_id);
    public function findByTitulo(string $titulo);
    public function findByDescripcion(string $descripcion);
    public function findByFecha(string $fecha_inicio, string $fecha_fin);
    public function findByLugar(string $lugar);
    public function findByCupo(int $cupo);
    public function findByEstado(bool $estado);
}