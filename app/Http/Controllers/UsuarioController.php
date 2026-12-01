<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesWithPermissions;
use App\Http\Requests\UsuarioRequest;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;

class UsuarioController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions;

    public static function permissions(): array
    {
        return [
            'index' => 'usuarios.view',
            'show' => 'usuarios.view',
            'store' => 'usuarios.create',
            'update' => 'usuarios.update',
            'destroy' => 'usuarios.delete',
        ];
    }

    public function __construct(
        private UsuarioService $service
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Usuarios obtenidos correctamente.',
            'data' => $this->service->getAll(),
        ]);
    }

    public function store(UsuarioRequest $request): JsonResponse
    {
        $usuario = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Usuario creado correctamente.',
            'data' => $usuario,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $usuario = $this->service->getById($id);

        if (!$usuario) {
            return response()->json([
                'message' => 'No hay ningún usuario con ese id.',
            ], 404);
        }

        return response()->json([
            'message' => 'Usuario obtenido correctamente.',
            'data' => $usuario,
        ]);
    }

    public function update(UsuarioRequest $request, int $id): JsonResponse
    {
        $usuario = $this->service->update($id, $request->validated());

        if (!$usuario) {
            return response()->json([
                'message' => 'No hay ningún usuario con ese id.',
            ], 404);
        }

        return response()->json([
            'message' => 'Usuario actualizado correctamente.',
            'data' => $usuario,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $eliminado = $this->service->delete($id);

        if (!$eliminado) {
            return response()->json([
                'message' => 'No hay ningún usuario con ese id.',
            ], 404);
        }

        return response()->json([
            'message' => 'Usuario eliminado correctamente.',
        ]);
    }

    public function findByName(string $name): JsonResponse
    {
        return response()->json([
            'message' => 'Usuarios encontrados por nombre.',
            'data' => $this->service->findByName($name),
        ]);
    }

    public function findByEmail(string $email): JsonResponse
    {
        return response()->json([
            'message' => 'Usuarios encontrados por correo.',
            'data' => $this->service->findByEmail($email),
        ]);
    }
}