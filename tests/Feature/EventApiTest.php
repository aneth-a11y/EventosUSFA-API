<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    // Listar eventos
    public function test_can_list_events(): void
    {
        Event::create([
            'title' => 'Feria tecnológica',
            'starts_at' => '2026-12-20 09:00:00',
            'venue' => 'Aula 203',
            'capacity' => 40,
            'status' => 'programado',
        ]);

        $response = $this->getJson('/api/events');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'title' => 'Feria tecnológica',
            ]);
    }

    // Crear evento
    public function test_can_create_event(): void
    {
        $response = $this->postJson('/api/events', [
            'title' => 'Congreso universitario',
            'description' => 'Evento de prueba',
            'starts_at' => '2026-12-20 09:00:00',
            'venue' => 'Auditorio',
            'capacity' => 50,
            'status' => 'programado',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'title' => 'Congreso universitario',
            ]);

        $this->assertDatabaseHas('events', [
            'title' => 'Congreso universitario',
        ]);
    }

    // Rechazar evento inválido
    public function test_rejects_invalid_event(): void
    {
        $response = $this->postJson('/api/events', [
            'title' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'title',
                'starts_at',
                'venue',
                'capacity',
            ]);
    }

    // Buscar evento inexistente
    public function test_returns_404_for_missing_event(): void
    {
        $response = $this->getJson('/api/events/99999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Evento no encontrado',
            ]);
    }

    // Actualizar evento correctamente
    public function test_can_update_event(): void
    {
        $event = Event::create([
            'title' => 'Evento antiguo',
            'starts_at' => '2026-12-20 09:00:00',
            'venue' => 'Aula 203',
            'capacity' => 40,
            'status' => 'programado',
        ]);

        $response = $this->putJson('/api/events/' . $event->id, [
            'title' => 'Evento actualizado',
            'venue' => 'Auditorio principal',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'title' => 'Evento actualizado',
                'venue' => 'Auditorio principal',
            ]);

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Evento actualizado',
            'venue' => 'Auditorio principal',
        ]);
    }

    // Rechazar actualización inválida
    public function test_rejects_invalid_event_update(): void
    {
        $event = Event::create([
            'title' => 'Evento de prueba',
            'starts_at' => '2026-12-20 09:00:00',
            'venue' => 'Aula 203',
            'capacity' => 40,
            'status' => 'programado',
        ]);

        $response = $this->putJson('/api/events/' . $event->id, [
            'capacity' => 0,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['capacity']);
    }

    // Evento inexistente al actualizar
    public function test_returns_404_when_updating_missing_event(): void
    {
        $response = $this->putJson('/api/events/99999', [
            'title' => 'Evento actualizado',
        ]);

        $response->assertStatus(404);
    }

    // Eliminar evento correctamente
    public function test_can_delete_event(): void
    {
        $event = Event::create([
            'title' => 'Evento para eliminar',
            'starts_at' => '2026-12-20 09:00:00',
            'venue' => 'Aula 203',
            'capacity' => 40,
            'status' => 'programado',
        ]);

        $response = $this->deleteJson('/api/events/' . $event->id);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Evento eliminado correctamente',
            ]);

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);
    }

    // Evento inexistente al eliminar
    public function test_returns_404_when_deleting_missing_event(): void
    {
        $response = $this->deleteJson('/api/events/99999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Evento no encontrado',
            ]);
    }
}
