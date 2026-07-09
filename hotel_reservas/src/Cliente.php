<?php

namespace App;

class Cliente
{
    private string $nombre;
    private string $email;
    private string $telefono;

    public function __construct(string $nombre, string $email, string $telefono)
    {
        // CP-01: el nombre no puede estar vacío
        if (trim($nombre) === '') {
            throw new \InvalidArgumentException('El nombre del cliente no puede estar vacío.');
        }

        // CP-02: el email debe tener un formato válido
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('El formato del email no es válido.');
        }

        $this->nombre = $nombre;
        $this->email = $email;
        $this->telefono = $telefono;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
