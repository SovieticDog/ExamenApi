<?php

namespace App\Http\Controllers;

use App\Services\UsuarioService;
use App\Http\Requests\UsuarioRequest;

class UsuarioController extends Controller
{
    public function __construct(
        private UsuarioService $usuarioService
    ) {
    }

    public function index()
    {
        $registros = $this->usuarioService->getAll();

        return response()->json([
            'message' => 'Se listaron los usuarios correctamente',
            'data' => $registros
        ], 200);
    }

    public function store(UsuarioRequest $request)
    {
        $registro = $this->usuarioService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'El usuario se creó correctamente',
            'datosRegistrados' => $registro
        ], 201);
    }

    public function show(string $id)
    {
        $registro = $this->usuarioService->getById($id);

        return response()->json([
            'message' => 'Se listó el usuario correctamente',
            'data' => $registro
        ], 200);
    }

    public function update(UsuarioRequest $request, string $id)
    {
        $registroActualizado = $this->usuarioService->update(
            $id,
            $request->validated()
        );

        return response()->json([
            'message' => 'El usuario se actualizó correctamente',
            'data' => $registroActualizado
        ], 200);
    }

    public function destroy(string $id)
    {
        $this->usuarioService->delete($id);

        return response()->json([
            'message' => 'El usuario se eliminó correctamente'
        ], 200);
    }

    public function findByName(string $name)
    {
        $registros = $this->usuarioService->findByName($name);

        return response()->json([
            'message' => 'Se listaron los usuarios por nombre',
            'data' => $registros
        ], 200);
    }

    public function findByEmail(string $email)
    {
        $registros = $this->usuarioService->findByEmail($email);

        return response()->json([
            'message' => 'Se listaron los usuarios por correo',
            'data' => $registros
        ], 200);
    }
}
