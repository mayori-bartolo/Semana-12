<?php

namespace App;

class Reserva
{
    private Cliente $cliente;
    private Habitacion $habitacion;
    private string $fechaIngreso;
    private string $fechaSalida;

    public function __construct(Cliente $cliente, Habitacion $habitacion, string $fechaIngreso, string $fechaSalida)
    {
        // CP-07: la fecha de ingreso debe tener formato YYYY-MM-DD
        $ingreso = \DateTime::createFromFormat('Y-m-d', $fechaIngreso);
        if (!$ingreso || $ingreso->format('Y-m-d') !== $fechaIngreso) {
            throw new \InvalidArgumentException('La fecha de ingreso no tiene un formato válido (YYYY-MM-DD).');
        }

        // CP-08: la fecha de ingreso no puede ser en el pasado
        $hoy = new \DateTime('today');
        if ($ingreso < $hoy) {
            throw new \InvalidArgumentException('La fecha de ingreso no puede ser en el pasado.');
        }

        // La fecha de salida también debe tener formato válido
        $salida = \DateTime::createFromFormat('Y-m-d', $fechaSalida);
        if (!$salida || $salida->format('Y-m-d') !== $fechaSalida) {
            throw new \InvalidArgumentException('La fecha de salida no tiene un formato válido (YYYY-MM-DD).');
        }

        // CP-09: la fecha de salida debe ser posterior a la de ingreso
        if ($salida <= $ingreso) {
            throw new \InvalidArgumentException('La fecha de salida debe ser posterior a la fecha de ingreso.');
        }

        $this->cliente = $cliente;
        $this->habitacion = $habitacion;
        $this->fechaIngreso = $fechaIngreso;
        $this->fechaSalida = $fechaSalida;
    }

    public function calcularTotal(): float
    {
        // CP-10: los días de estadía se calculan con la diferencia real entre fechas
        $ingreso = new \DateTime($this->fechaIngreso);
        $salida = new \DateTime($this->fechaSalida);
        $dias = $ingreso->diff($salida)->days;

        return $dias * $this->habitacion->getPrecio();
    }
}
