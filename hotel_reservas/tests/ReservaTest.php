<?php

namespace Tests;

use App\Cliente;
use App\Habitacion;
use App\Reserva;
use PHPUnit\Framework\TestCase;


class ReservaTest extends TestCase
{
    private Cliente $cliente;
    private Habitacion $habitacion;

    protected function setUp(): void
    {
        $this->cliente = new Cliente('Juan Perez', 'juan@correo.com', '999999999');
        $this->habitacion = new Habitacion(101, 'Simple', 100.0);
    }

   
    public function testFechaIngresoInvalida(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Reserva($this->cliente, $this->habitacion, 'invalida', '2026-12-31');
    }

    
    public function testFechaIngresoPasado(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Reserva($this->cliente, $this->habitacion, '2020-01-01', '2020-01-05');
    }

    
    public function testFechaSalidaAnterior(): void
    {
        $ingreso = (new \DateTime('+5 days'))->format('Y-m-d');
        $salida = (new \DateTime('+2 days'))->format('Y-m-d');

        $this->expectException(\InvalidArgumentException::class);

        new Reserva($this->cliente, $this->habitacion, $ingreso, $salida);
    }

    
    public function testCalcularTotal(): void
    {
        $ingreso = (new \DateTime('+1 day'))->format('Y-m-d');
        $salida = (new \DateTime('+4 days'))->format('Y-m-d');

        $reserva = new Reserva(
            $this->cliente,
            $this->habitacion,
            $ingreso,
            $salida
        );

        $total = $reserva->calcularTotal();

        $this->assertInstanceOf(Reserva::class, $reserva);
        $this->assertEquals(300.0, $total);
        $this->assertIsFloat($total);
        $this->assertGreaterThan(0, $total);
    }
}