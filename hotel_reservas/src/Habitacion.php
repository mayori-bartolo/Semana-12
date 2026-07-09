<?php

namespace App;

class Habitacion
{
    private int $numero;
    private string $tipo;
    private float $precio;
    private bool $disponible;

    public function __construct(int $numero, string $tipo, float $precio)
    {
        // CP-03: el número de habitación debe ser mayor a cero
        if ($numero <= 0) {
            throw new \InvalidArgumentException('El número de habitación debe ser mayor a cero.');
        }

        // CP-04: el precio debe ser mayor a cero
        if ($precio <= 0) {
            throw new \InvalidArgumentException('El precio debe ser mayor a cero.');
        }

        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->precio = $precio;
        $this->disponible = true;
    }

    public function reservar(): void
    {
        // CP-05 / CP-06: no se puede reservar una habitación que ya está ocupada
        if (!$this->disponible) {
            throw new \Exception('La habitación no está disponible para reservar.');
        }

        $this->disponible = false;
    }

    public function isDisponible(): bool
    {
        return $this->disponible;
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }
}
