<?php

namespace Tests;

use App\Cliente;
use PHPUnit\Framework\TestCase;


 
class ClienteTest extends TestCase
{
   
    public function testNombreVacio(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Cliente('', 'correo@dominio.com', '999999999');
    }

   
    public function testEmailInvalido(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Cliente('Juan Perez', 'invalido', '999999999');
    }

    
}