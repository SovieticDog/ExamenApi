<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Concerns\AuthorizesWithPermissions;
use Illuminate\Routing\Controllers\HasMiddleware;

class RoleController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions;

    public static function permissions(): array
    {
        return [
            'index' => 'roles.view',
            'show' => 'roles.view',
            'conProductos' => 'roles.view',
            'store' => 'roles.create',
            'update' => 'roles.update',
            'destroy' => 'roles.delete',
        ];
    }

    public function __construct(
        protected RoleService $service
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Roles obtenidos correctamente.',
            'data' => $this->service->listar(),
        ]);
    }

    public function store(RoleRequest $request): JsonResponse
    {
        $role = $this->service->crear($request->validated());

        return response()->json([
            'message' => 'Rol creado correctamente.',
            'data' => $role,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $role = $this->service->obtener($id);

        if (!$role) {
            return response()->json([
                'message' => 'No hay ningun rol con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'Rol obtenido correctamente.',
            'data' => $role,
        ]);
    }

    public function update(RoleRequest $request, int $id): JsonResponse
    {
        $role = $this->service->actualizar($id, $request->validated());

        if (!$role) {
            return response()->json([
                'message' => 'No hay ningun rol con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'Rol actualizado correctamente.',
            'data' => $role,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $eliminado = $this->service->eliminar($id);

        if (!$eliminado) {
            return response()->json([
                'message' => 'No hay ningun rol con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'Rol eliminado correctamente.',
        ]);
    }
}