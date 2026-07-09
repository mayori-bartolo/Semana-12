<?php

namespace Tests;

use App\Habitacion;
use PHPUnit\Framework\TestCase;


class HabitacionTest extends TestCase
{
  
    public function testNumeroCero(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Habitacion(0, 'Simple', 100.0);
    }

    
    public function testNumeroNegativo(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Habitacion(-5, 'Simple', 100.0);
    }

 
    public function testPrecioCero(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Habitacion(101, 'Simple', 0.0);
    }

    
    
    public function testPrecioNegativo(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Habitacion(101, 'Simple', -50.0);
    }

    
    public function testReservarHabitacionDisponible(): void
    {
        $habitacion = new Habitacion(101, 'Simple', 100.0);

        $this->assertTrue($habitacion->isDisponible());
        $this->assertEquals(101, $habitacion->getNumero());
        $this->assertEquals(100.0, $habitacion->getPrecio());

        $habitacion->reservar();

        $this->assertFalse($habitacion->isDisponible());
    }

    
    public function testReservarHabitacionNoDisponible(): void
    {
        $habitacion = new Habitacion(101, 'Simple', 100.0);
        $habitacion->reservar();

        $this->expectException(\Exception::class);

        $habitacion->reservar();
    }
}