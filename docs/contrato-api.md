# Contrato de API REST
## Sistema de alquiler de vehículos

### 1. Información general

- **Base URL:** `http://localhost/romanE_prograIII/server/public`
- **Formato de intercambio:** JSON.
- **Métodos HTTP:** GET, POST, PUT y DELETE.
- **Content-Type:** `application/json`.
- **Codificación:** UTF-8.

### 2. Vehículos

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/vehiculos` | Consultar todos los vehículos |
| GET | `/api/vehiculos/{id}` | Consultar un vehículo |
| POST | `/api/vehiculos` | Registrar un vehículo |
| PUT | `/api/vehiculos/{id}` | Actualizar un vehículo |
| DELETE | `/api/vehiculos/{id}` | Eliminar un vehículo |

#### Registrar vehículo

**POST** `/api/vehiculos`

Solicitud JSON:

```json
{
  "patente": "ABC123",
  "marca": "Toyota",
  "modelo": "Corolla",
  "precio_por_dia": 50000,
  "disponible": true
}
```

Todos los campos son obligatorios al registrar un vehículo. La patente debe ser única y el precio por día debe ser positivo.

Para actualizar un vehículo se utiliza PUT y se envían los campos que se desean modificar.

### 3. Clientes

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/clientes` | Consultar todos los clientes |
| GET | `/api/clientes/{id}` | Consultar un cliente |
| POST | `/api/clientes` | Registrar un cliente |
| PUT | `/api/clientes/{id}` | Actualizar un cliente |
| DELETE | `/api/clientes/{id}` | Eliminar un cliente |

#### Registrar cliente

**POST** `/api/clientes`

Solicitud JSON:

```json
{
  "nombre": "Juan Pérez",
  "dni": "30123456",
  "licencia_conducir": "B123456",
  "telefono": "3434567890"
}
```

Todos los campos son obligatorios al registrar un cliente. El DNI debe ser único.

Para actualizar un cliente se utiliza PUT y se envían los campos que se desean modificar.

### 4. Alquileres

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/alquileres` | Consultar todos los alquileres |
| GET | `/api/alquileres/activos` | Consultar alquileres activos |
| GET | `/api/alquileres/historicos` | Consultar alquileres finalizados |
| GET | `/api/alquileres/{id}` | Consultar un alquiler |
| POST | `/api/alquileres` | Registrar un alquiler |
| PUT | `/api/alquileres/{id}/devolucion` | Registrar una devolución |

#### Registrar alquiler

**POST** `/api/alquileres`

Solicitud JSON:

```json
{
  "vehiculo_id": 1,
  "cliente_id": 1,
  "fecha_inicio": "2026-12-10",
  "fecha_fin_prevista": "2026-12-15"
}
```

El servidor realiza las siguientes operaciones:

- Comprueba que existan el vehículo y el cliente.
- Comprueba que el vehículo esté habilitado.
- Valida las fechas.
- Impide períodos de alquiler superpuestos.
- Calcula el importe total.
- Asigna el estado `activo`.
- Establece la fecha de devolución en `null`.

El importe total y el estado son determinados por el servidor, no por el cliente.

#### Registrar devolución

**PUT** `/api/alquileres/{id}/devolucion`

Solicitud JSON:

```json
{}
```

El servidor registra la fecha de devolución y cambia el estado del alquiler a `finalizado`.

No permite devolver nuevamente un alquiler que ya está finalizado.

### 5. Códigos de estado HTTP

| Código | Significado |
|---|---|
| 200 | Solicitud procesada correctamente |
| 400 | JSON inválido o cuerpo incorrecto |
| 404 | Ruta o recurso inexistente |
| 409 | Conflicto con el estado o las reglas del negocio |
| 422 | Error de validación de datos |
| 500 | Error interno del servidor o de base de datos |

Las operaciones POST responden actualmente con HTTP 200.

### 6. Estructura de respuestas

#### Respuesta exitosa

```json
{
  "success": true,
  "message": "Operación realizada correctamente.",
  "data": {}
}
```

#### Respuesta con error

```json
{
  "success": false,
  "message": "Descripción del error."
}
```

El contenido de `data` depende del recurso y de la operación solicitada.

### 7. Reglas de negocio

Las siguientes reglas se validan en el servidor:

1. Un vehículo no puede tener dos alquileres activos en períodos superpuestos.
2. La fecha de inicio no puede ser anterior a la fecha actual.
3. La fecha de fin prevista no puede ser anterior a la fecha de inicio.
4. El importe total se calcula en el servidor.
5. No se puede devolver un alquiler que ya está finalizado.
6. No se pueden eliminar vehículos o clientes que tengan alquileres asociados.

### 8. Consideraciones técnicas

- La API utiliza PHP y Eloquent ORM.
- La persistencia se realiza en MariaDB.
- Las solicitudes y respuestas intercambian información mediante JSON.
- El frontend consumirá los endpoints mediante JavaScript Fetch.
- Las validaciones del frontend complementan, pero no reemplazan, las validaciones del servidor.
