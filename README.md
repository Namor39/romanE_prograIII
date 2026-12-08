# Sistema de alquiler de vehículos

Sistema web básico para administrar vehículos y clientes, registrar alquileres y gestionar devoluciones. Desarrollado como proyecto de Programación III.

## Tecnologías utilizadas

- **PHP:** lógica del servidor y API REST.
- **Composer:** administración de dependencias.
- **Eloquent ORM:** interacción con la base de datos.
- **MariaDB:** sistema de gestión de base de datos.
- **HTML y CSS:** estructura y estilos de la interfaz.
- **JavaScript:** comunicación con la API mediante Fetch.

## Requisitos

Para ejecutar el proyecto se necesita:

- XAMPP.
- Apache.
- PHP 8.5 o compatible con las dependencias.
- MariaDB.
- Composer.
- Navegador web.

## Instalación y configuración

### 1. Descargar el proyecto

Ubicar la carpeta del proyecto dentro del directorio `htdocs` de XAMPP:

```text
C:\xampp\htdocs\romanE_prograIII
```

### 2. Crear la base de datos

Iniciar Apache y MySQL desde el panel de XAMPP.

Abrir phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Importar el archivo:

```text
docs/romane_prograiii.sql
```

Este archivo crea la base de datos `romane_prograiii` y sus tres tablas:

- `vehiculos`
- `clientes`
- `alquileres`

La exportación contiene la estructura y las relaciones, pero no incluye datos de prueba.

### 3. Instalar las dependencias

Abrir una terminal dentro de la carpeta `server`:

```powershell
cd C:\xampp\htdocs\romanE_prograIII\server
```

Ejecutar:

```powershell
composer install
```

Esto instala las dependencias necesarias para el funcionamiento del backend.

### 4. Configurar la conexión a la base de datos

En `server/.env` se encuentran los datos de conexión:

```env
APP_ENV=local
APP_DEBUG=true
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=romane_prograiii
DB_USERNAME=root
DB_PASSWORD=
DB_CHARSET=utf8mb4
```

Modificar los valores si la configuración local de MariaDB es diferente.

### 5. Ejecutar el proyecto

Iniciar Apache y MySQL desde XAMPP.

Abrir la interfaz web:

```text
http://localhost/romanE_prograIII/client/
```

La API se encuentra disponible en:

```text
http://localhost/romanE_prograIII/server/public/api
```

## Funcionalidades

### Vehículos

- Registrar vehículos.
- Consultar vehículos registrados.
- Consultar un vehículo por su ID.
- Actualizar sus datos.
- Eliminar vehículos que no tengan alquileres asociados.
- Habilitar o deshabilitar vehículos para nuevos alquileres.

### Clientes

- Registrar clientes.
- Consultar clientes registrados.
- Consultar un cliente por su ID.
- Actualizar sus datos.
- Eliminar clientes que no tengan alquileres asociados.

### Alquileres

- Registrar nuevos alquileres.
- Consultar todos los alquileres.
- Consultar alquileres activos.
- Consultar alquileres históricos.
- Consultar un alquiler por su ID.
- Registrar la devolución de un vehículo.

## Endpoints de la API

La API utiliza respuestas en formato JSON.

### Vehículos

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/vehiculos` | Listar vehículos |
| GET | `/api/vehiculos/{id}` | Consultar vehículo |
| POST | `/api/vehiculos` | Registrar vehículo |
| PUT | `/api/vehiculos/{id}` | Actualizar vehículo |
| DELETE | `/api/vehiculos/{id}` | Eliminar vehículo |

### Clientes

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/clientes` | Listar clientes |
| GET | `/api/clientes/{id}` | Consultar cliente |
| POST | `/api/clientes` | Registrar cliente |
| PUT | `/api/clientes/{id}` | Actualizar cliente |
| DELETE | `/api/clientes/{id}` | Eliminar cliente |

### Alquileres

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/alquileres` | Listar todos los alquileres |
| GET | `/api/alquileres/activos` | Listar alquileres activos |
| GET | `/api/alquileres/historicos` | Listar alquileres finalizados |
| GET | `/api/alquileres/{id}` | Consultar alquiler |
| POST | `/api/alquileres` | Registrar alquiler |
| PUT | `/api/alquileres/{id}/devolucion` | Registrar devolución |

## Ejemplos de solicitudes

### Registrar un vehículo

`POST /api/vehiculos`

```json
{
    "patente": "ABC123",
    "marca": "Toyota",
    "modelo": "Corolla",
    "precio_por_dia": 35000,
    "disponible": true
}
```

### Registrar un cliente

`POST /api/clientes`

```json
{
    "nombre": "Juan Pérez",
    "dni": "35222564",
    "licencia_conducir": "B123456",
    "telefono": "3434166333"
}
```

### Registrar un alquiler

`POST /api/alquileres`

```json
{
    "vehiculo_id": 1,
    "cliente_id": 1,
    "fecha_inicio": "2026-12-22",
    "fecha_fin_prevista": "2026-12-25"
}
```

El importe total se calcula automáticamente en el servidor según los días del alquiler y el precio diario del vehículo.

Para registrar una devolución:

`PUT /api/alquileres/{id}/devolucion`

Enviar un objeto JSON vacío:

```json
{}
```

## Reglas de negocio

- No se permite registrar alquileres con fechas pasadas.
- La fecha de finalización prevista debe ser igual o posterior a la fecha de inicio.
- Un vehículo no puede tener dos alquileres activos con períodos superpuestos.
- Los vehículos deshabilitados no pueden alquilarse.
- El importe total se calcula en el servidor.
- No se puede registrar la devolución antes de la fecha de inicio.
- No se puede devolver un alquiler que ya está finalizado.
- Los vehículos y clientes con alquileres asociados no se pueden eliminar.
- Al registrar una devolución, el alquiler pasa al estado `finalizado`.

## Respuestas HTTP

La API utiliza los siguientes códigos de estado:

| Código | Descripción |
|---|---|
| 200 | Solicitud procesada correctamente |
| 400 | Solicitud incorrecta o JSON inválido |
| 404 | Recurso o ruta no encontrada |
| 409 | Conflicto con una regla del sistema |
| 422 | Error de validación |
| 500 | Error interno del servidor |

## Estructura del proyecto

```text
romanE_prograIII/
│
├── client/
│   ├── css/
│   │   └── estilos.css
│   ├── js/
│   │   └── app.js
│   └── index.html
│
├── docs/
│   ├── contrato-api.md
│   └── romane_prograiii.sql
│
├── server/
│   ├── app/
│   │   ├── controllers/
│   │   ├── core/
│   │   ├── models/
│   │   ├── repositories/
│   │   └── services/
│   ├── bootstrap/
│   ├── config/
│   ├── public/
│   ├── routes/
│   ├── .env
│   ├── composer.json
│   └── composer.lock
│
└── README.md
```

## Documentación adicional

En `docs/contrato-api.md` se encuentra la documentación detallada de los endpoints, parámetros, solicitudes y respuestas de la API.

En `docs/romane_prograiii.sql` se encuentra el archivo SQL necesario para crear la estructura de la base de datos.