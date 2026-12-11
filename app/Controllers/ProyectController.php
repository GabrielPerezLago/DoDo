<?php

namespace App\Controllers;
use App\Models\Proyect;

class ProyectController
{
    private static ?Proyect $proyect = null;
    public function __construct()
    {
        self::$proyect = new Proyect();
    }


    public function list(): ?array
    {
        return self::$proyect->getAll();
    }

    public function addColab(string $proyectId, string $email): bool| string
    {
        $find = self::$proyect->findById($proyectId);

        if ($proyectId === []) return 'El proyecto no existia';

        return self::$proyect->innerColabToProyect($proyectId, $email);
    }

    public function getProyect(string $_id): array
    {
        return self::$proyect->findById($_id);  
    }



}