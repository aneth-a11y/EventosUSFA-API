# EventosUSFA - API REST

API REST desarrollada con Laravel 13 para la gestión de eventos universitarios del proyecto EventosUSFA.

## Tecnologías utilizadas

- PHP 8.3 o superior.
- Laravel 13.
- SQLite.
- Composer.
- PHPUnit (pruebas automatizadas).

## Instalación y ejecución

1. Instalar las dependencias:

```bash
composer install
```

2. Configurar el archivo `.env`.

3. Ejecutar las migraciones:

```bash
php artisan migrate
```

4. Iniciar el servidor:

```bash
php artisan serve
```

La API estará disponible en:

http://127.0.0.1:8000

## Endpoints de eventos

| Método | URL | Descripción |
|---|---|---|
| GET | /api/events | Listar eventos |
| POST | /api/events | Registrar evento |
| GET | /api/events/{id} | Mostrar evento |
| PUT | /api/events/{id} | Actualizar evento |
| PATCH | /api/events/{id} | Actualizar parcialmente |
| DELETE | /api/events/{id} | Eliminar evento |

## Ejemplo de registro (POST)

URL:

`POST /api/events`

Datos JSON:

```json
{
    "title": "Feria tecnológica",
    "description": "Exposición universitaria",
    "starts_at": "2026-12-20 09:00:00",
    "venue": "Auditorio",
    "capacity": 50,
    "status": "programado"
}
```

Respuesta esperada:

- 201 Created: evento registrado correctamente.
- 422 Unprocessable Content: datos inválidos.

## Ejemplo de actualización (PUT)

URL:

`PUT /api/events/1`

Datos JSON:

```json
{
    "title": "Feria tecnológica actualizada",
    "venue": "Auditorio principal"
}
```

Respuesta esperada:

- 200 OK: evento actualizado correctamente.
- 404 Not Found: evento no encontrado.
- 422 Unprocessable Content: datos inválidos.

## Ejemplo de actualización parcial (PATCH)

URL:

`PATCH /api/events/1`

Datos JSON:

```json
{
    "capacity": 100
}
```

Respuesta esperada:

- 200 OK: evento actualizado correctamente.
- 404 Not Found: evento no encontrado.
- 422 Unprocessable Content: datos inválidos.

## Ejemplo de eliminación (DELETE)

URL:

`DELETE /api/events/1`

Respuesta esperada:

- 200 OK: evento eliminado correctamente.
- 404 Not Found: evento no encontrado.

## Validaciones

Los eventos utilizan las siguientes reglas:

- title: obligatorio, texto y máximo 255 caracteres.
- description: texto opcional.
- starts_at: obligatorio y debe ser una fecha válida.
- venue: obligatorio, texto y máximo 255 caracteres.
- capacity: obligatorio, número entero mayor o igual a 1.
- status: programado, cancelado o finalizado.

## Pruebas automatizadas

Para ejecutar las pruebas:

```bash
php artisan test
```

Las pruebas verifican:

- Listado de eventos.
- Registro de eventos.
- Validación de datos.
- Consulta de eventos inexistentes.
- Actualización de eventos.
- Rechazo de actualizaciones inválidas.
- Eliminación de eventos.
- Respuestas 404 y 422.

## Proyecto

**Nombre:** EventosUSFA  
**Asignatura:** PPS-320  
**Framework:** Laravel 13
