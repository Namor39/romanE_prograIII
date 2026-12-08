<?php

namespace App\Services;

use App\Models\Alquiler;
use App\Models\Vehiculo;
use App\Models\Cliente;
use App\Repositories\AlquilerRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Capsule\Manager as Capsule;
use DateTimeImmutable;
use InvalidArgumentException;
use RuntimeException;

class AlquilerService
{
    private AlquilerRepository $alquilerRepository;

    public function __construct()
    {
        $this->alquilerRepository = new AlquilerRepository();
    }

    // Obtener todos los alquileres
    public function obtenerTodos(): Collection
    {
        return $this->alquilerRepository->obtenerTodos();
    }

    // Obtener alquileres activos
    public function obtenerActivos(): Collection
    {
        return $this->alquilerRepository->obtenerActivos();
    }

    // Obtener alquileres históricos
    public function obtenerHistoricos(): Collection
    {
        return $this->alquilerRepository->obtenerHistoricos();
    }

    // Buscar un alquiler por su ID
    public function buscarPorId(int $id): ?Alquiler
    {
        return $this->alquilerRepository->buscarPorId($id);
    }

    // Registrar un alquiler
    public function crear(array $datos): Alquiler
    {
        $datos = $this->validarDatos($datos);

        return Capsule::connection()->transaction(function () use ($datos) {

            $vehiculo = Vehiculo::whereKey($datos['vehiculo_id'])
                ->lockForUpdate()
                ->first();

            if (!$vehiculo) {
                throw new InvalidArgumentException(
                    'El vehículo indicado no existe.'
                );
            }

            if (!$vehiculo->disponible) {
                throw new RuntimeException(
                    'El vehículo no está habilitado para nuevos alquileres.'
                );
            }

            if (!Cliente::whereKey($datos['cliente_id'])->exists()) {
                throw new InvalidArgumentException(
                    'El cliente indicado no existe.'
                );
            }

            $fechaInicio = $datos['fecha_inicio'];
            $fechaFin = $datos['fecha_fin_prevista'];

            $hoy = date('Y-m-d');

            if ($fechaInicio < $hoy) {
                throw new InvalidArgumentException(
                    'La fecha de inicio no puede ser anterior a hoy.'
                );
            }

            if ($fechaFin < $fechaInicio) {
                throw new InvalidArgumentException(
                    'La fecha de fin no puede ser anterior a la fecha de inicio.'
                );
            }

            // Comprobar si existe un alquiler activo superpuesto
            $superpuesto = Alquiler::where('vehiculo_id', $vehiculo->id)
                ->where('estado', 'activo')
                ->whereDate('fecha_inicio', '<=', $fechaFin)
                ->whereDate('fecha_fin_prevista', '>=', $fechaInicio)
                ->exists();

            if ($superpuesto) {
                throw new RuntimeException(
                    'El vehículo ya tiene un alquiler activo en ese período.'
                );
            }

            // Calcular los días de alquiler, incluyendo ambos extremos
            $fechaInicioObj = new DateTimeImmutable($fechaInicio);
            $fechaFinObj = new DateTimeImmutable($fechaFin);

            $dias = $fechaInicioObj->diff($fechaFinObj)->days + 1;

            // Calcular el importe exclusivamente en el servidor
            $importeTotal = $dias * (float) $vehiculo->precio_por_dia;

            $datos['importe_total'] = number_format(
                $importeTotal,
                2,
                '.',
                ''
            );

            $datos['estado'] = 'activo';
            $datos['fecha_devolucion'] = null;

            return $this->alquilerRepository->crear($datos);
        });
    }

    // Validar los datos recibidos para registrar un alquiler
    private function validarDatos(array $datos): array
    {
        $camposPermitidos = [
            'vehiculo_id',
            'cliente_id',
            'fecha_inicio',
            'fecha_fin_prevista',
        ];

        foreach ($datos as $campo => $valor) {
            if (!in_array($campo, $camposPermitidos, true)) {
                throw new InvalidArgumentException(
                    "El campo '{$campo}' no está permitido."
                );
            }
        }

        // Comprobar los campos obligatorios
        foreach ($camposPermitidos as $campo) {
            if (!array_key_exists($campo, $datos)) {
                throw new InvalidArgumentException(
                    "El campo '{$campo}' es obligatorio."
                );
            }
        }

        // Validar los identificadores
        foreach (['vehiculo_id', 'cliente_id'] as $campo) {
            $id = filter_var(
                $datos[$campo],
                FILTER_VALIDATE_INT
            );

            if ($id === false || $id <= 0) {
                throw new InvalidArgumentException(
                    "El campo '{$campo}' debe ser un número entero positivo."
                );
            }

            $datos[$campo] = $id;
        }

        // Validar las fechas
        $datos['fecha_inicio'] = $this->validarFecha(
            $datos['fecha_inicio'],
            'fecha_inicio'
        );

        $datos['fecha_fin_prevista'] = $this->validarFecha(
            $datos['fecha_fin_prevista'],
            'fecha_fin_prevista'
        );

        return $datos;
    }

    // Comprobar que una fecha sea real y tenga formato YYYY-MM-DD
    private function validarFecha($valor, string $campo): string
    {
        if (
            !is_string($valor) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor)
        ) {
            throw new InvalidArgumentException(
                "El campo '{$campo}' debe tener el formato YYYY-MM-DD."
            );
        }

        $fecha = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $valor
        );

        $errores = DateTimeImmutable::getLastErrors();

        if (
            $fecha === false ||
            ($errores !== false && (
                $errores['warning_count'] > 0 ||
                $errores['error_count'] > 0
            )) ||
            $fecha->format('Y-m-d') !== $valor
        ) {
            throw new InvalidArgumentException(
                "El campo '{$campo}' no contiene una fecha válida."
            );
        }

        return $fecha->format('Y-m-d');
    }

    // Registrar la devolución de un alquiler
    public function devolver(int $id): Alquiler
    {
        return Capsule::connection()->transaction(function () use ($id) {

            $alquiler = Alquiler::whereKey($id)
                ->lockForUpdate()
                ->first();

            if (!$alquiler) {
                throw new ModelNotFoundException(
                    'El alquiler indicado no existe.'
                );
            }

            if ($alquiler->estado === 'finalizado') {
                throw new RuntimeException(
                    'El alquiler ya fue finalizado.'
                );
            }

            // Impedir la devolución antes de la fecha de inicio
            $hoy = new DateTimeImmutable('today');

            $fechaInicio = new DateTimeImmutable(
                $alquiler->fecha_inicio->format('Y-m-d')
            );

            if ($fechaInicio > $hoy) {
                throw new InvalidArgumentException(
                    'No se puede registrar la devolución antes de la fecha de inicio del alquiler.'
                );
            }

            // Registrar la devolución
            $alquiler->fecha_devolucion = date('Y-m-d');
            $alquiler->estado = 'finalizado';
            $alquiler->save();

            return $alquiler->load(['vehiculo', 'cliente']);
        });
    }
}
