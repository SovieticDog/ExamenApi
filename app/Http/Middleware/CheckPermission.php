<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
<<<<<<< HEAD
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user || !$user->hasPermission($permission)) {
            return response()->json([
                'message' => 'No tienes permisos para realizar esta acción.',
            ], 403);
=======
    public function handle(Request $request, Closure $next, string $permission): Reponse
    {
        $user = $request->user();

        if(! $user || ! $user->hasPermission($permission)) {
            return response()->json([
                'message' => 'No tienes permisos para realizar está acción :(',
           ], 403);
>>>>>>> f727d9cc8915d59a3d280b05749a0f12ecefe0ea
        }

        return $next($request);
    }
}
