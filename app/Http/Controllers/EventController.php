<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Listar todos los eventos
    public function index()
    {
        return response()->json(Event::all(), 200);
    }

    // Registrar un evento
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'starts_at' => 'required|date',
            'venue' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'sometimes|string|in:programado,cancelado,finalizado',
        ]);

        $event = Event::create($validated);

        return response()->json($event, 201);
    }

    // Mostrar un evento específico
    public function show($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'message' => 'Evento no encontrado'
            ], 404);
        }

        return response()->json($event, 200);
    }

    // Actualizar un evento
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'message' => 'Evento no encontrado'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'starts_at' => 'sometimes|required|date',
            'venue' => 'sometimes|required|string|max:255',
            'capacity' => 'sometimes|required|integer|min:1',
            'status' => 'sometimes|string|in:programado,cancelado,finalizado',
        ]);

        $event->update($validated);

        return response()->json([
            'message' => 'Evento actualizado correctamente',
            'event' => $event
        ], 200);
    }

    // Eliminar un evento
    public function destroy($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'message' => 'Evento no encontrado'
            ], 404);
        }

        $event->delete();

        return response()->json([
            'message' => 'Evento eliminado correctamente'
        ], 200);
    }
}

