<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesWithPermissions;
use App\Http\Requests\EventosRequest;
use App\Services\EventosService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;

class EventosController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions;

    public static function permissions(): array
    {
        return [
            'index' => 'eventos.view',
            'show' => 'eventos.view',
            'store' => 'eventos.create',
            'update' => 'eventos.update',
            'destroy' => 'eventos.delete',
        ];
    }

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

        if (!$evento) {
            return response()->json([
                'message' => 'No hay ningún evento con ese id.',
            ], 404);
        }

        return response()->json([
            'message' => 'Evento obtenido correctamente.',
            'data' => $evento,
        ]);
    }

    public function update(EventosRequest $request, int $id): JsonResponse
    {
        $evento = $this->service->update($id, $request->validated());

        if (!$evento) {
            return response()->json([
                'message' => 'No hay ningún evento con ese id.',
            ], 404);
        }

        return response()->json([
            'message' => 'Evento actualizado correctamente.',
            'data' => $evento,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $eliminado = $this->service->delete($id);

        if (!$eliminado) {
            return response()->json([
                'message' => 'No hay ningún evento con ese id.',
            ], 404);
        }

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

        if ($valor === null) {
            return response()->json([
                'message' => 'El estado debe ser verdadero o falso.',
            ], 422);
        }

        return response()->json([
            'message' => 'Eventos encontrados por estado.',
            'data' => $this->service->findByEstado($valor),
        ]);
    }
}