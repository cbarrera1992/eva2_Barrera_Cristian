<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Listar clientes
     */
    public function index()
    {
        return response()->json(Client::all(), 200);
    }

    /**
     * Registrar cliente
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rut' => 'required|unique:clientes',
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:clientes',
            'telefono' => 'required'
        ]);

        $client = Client::create($validated);

        return response()->json($client, 201);
    }

    /**
     * Mostrar cliente por ID
     */
    public function show($id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Cliente no encontrado'
            ], 404);
        }

        return response()->json($client, 200);
    }

    /**
     * Actualizar cliente
     */
    public function update(Request $request, $id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Cliente no encontrado'
            ], 404);
        }

        $client->update($request->all());

        return response()->json($client, 200);
    }

    /**
     * Eliminar cliente
     */
    public function destroy($id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Cliente no encontrado'
            ], 404);
        }

        $client->delete();

        return response()->json([
            'message' => 'Cliente eliminado'
        ], 200);
    }
}