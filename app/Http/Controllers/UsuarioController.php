<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;

class UsuarioController extends Controller
{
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
        abort_if($usuario === null, 404);

        return response()->json([
            'message' => 'Usuario obtenido correctamente.',
            'data' => $usuario,
        ]);
    }

    public function update(UsuarioRequest $request, int $id): JsonResponse
    {
        $usuario = $this->service->update($id, $request->validated());
        abort_if($usuario === null, 404);

        return response()->json([
            'message' => 'Usuario actualizado correctamente.',
            'data' => $usuario,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $eliminado = $this->service->delete($id);
        abort_if($eliminado === null, 404);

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
