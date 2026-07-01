<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->user()->tokenCan('ver')) {
            return response()->json(['error' => 'Acceso denegado: No tienes permiso para ver.'], 403);
        }
        return response()->json(['mensaje' => 'Mostrando lista de productos (Lectura permitida)']);
    }

    public function store(Request $request)
    {
        if (!$request->user()->tokenCan('crear')) {
            return response()->json(['error' => 'Acceso denegado: No tienes permiso para crear.'], 403);
        }
        return response()->json(['mensaje' => 'Producto creado con éxito (Escritura permitida)']);
    }

    public function update(Request $request, string $id)
    {
        if (!$request->user()->tokenCan('editar')) {
            return response()->json(['error' => 'Acceso denegado: No tienes permiso para editar.'], 403);
        }
        return response()->json(['mensaje' => 'Producto editado con éxito (Escritura permitida)']);
    }

    public function destroy(Request $request, string $id)
    {
        if (!$request->user()->tokenCan('eliminar')) {
            return response()->json(['error' => 'Acceso denegado: No tienes permiso para eliminar.'], 403);
        }
        return response()->json(['mensaje' => 'Producto eliminado con éxito (Escritura permitida)']);
    }
}