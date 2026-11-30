<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventosRequest;
use App\Services\EventosService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventosController extends Controller
{
    public function __construct(
        private EventosService $service
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Eventos obtenidos correctamente.',
            'data' => $this->service->getAll(),
        ]);
    }

    public function store(EventosRequest $request): JsonResponse
    {
        return response()->json([
            'message' => 'Evento creado correctamente.',
            'data' => $this->service->create($request->validated()),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $evento = $this->service->getById($id);
        abort_if($evento === null, 404);

        return response()->json([
            'message' => 'Evento obtenido correctamente.',
            'data' => $evento,
        ]);
    }

    public function update(EventosRequest $request, int $id): JsonResponse
    {
        $evento = $this->service->update($id, $request->validated());
        abort_if($evento === null, 404);

        return response()->json([
            'message' => 'Evento actualizado correctamente.',
            'data' => $evento,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $eliminado = $this->service->delete($id);
        abort_if($eliminado === null, 404);

        return response()->json([
            'message' => 'Evento eliminado correctamente.',
        ]);
    }

    public function findByUsuario(int $userId): JsonResponse
    {
        return response()->json([
            'message' => 'Eventos encontrados por usuario.',
            'data' => $this->service->findByUsuario($userId),
        ]);
    }

    public function findByTitulo(string $titulo): JsonResponse
    {
        return response()->json([
            'message' => 'Eventos encontrados por título.',
            'data' => $this->service->findByTitulo($titulo),
        ]);
    }

    public function findByDescripcion(string $descripcion): JsonResponse
    {
        return response()->json([
            'message' => 'Eventos encontrados por descripción.',
            'data' => $this->service->findByDescripcion($descripcion),
        ]);
    }

    public function findByFecha(Request $request): JsonResponse
    {
        $fechas = $request->validate([
            'fecha_inicio' => ['required', 'date_format:Y-m-d'],
            'fecha_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:fecha_inicio'],
        ]);

        return response()->json([
            'message' => 'Eventos encontrados por rango de fechas.',
            'data' => $this->service->findByFecha(
                $fechas['fecha_inicio'],
                $fechas['fecha_fin'] . ' 23:59:59',
            ),
        ]);
    }

    public function findByLugar(string $lugar): JsonResponse
    {
        return response()->json([
            'message' => 'Eventos encontrados por lugar.',
            'data' => $this->service->findByLugar($lugar),
        ]);
    }

    public function findByCupo(int $cupo): JsonResponse
    {
        return response()->json([
            'message' => 'Eventos encontrados por cupo.',
            'data' => $this->service->findByCupo($cupo),
        ]);
    }

    public function findByEstado(string $estado): JsonResponse
    {
        $valor = filter_var($estado, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        abort_if($valor === null, 422, 'El estado debe ser verdadero o falso.');

        return response()->json([
            'message' => 'Eventos encontrados por estado.',
            'data' => $this->service->findByEstado($valor),
        ]);
    }
}