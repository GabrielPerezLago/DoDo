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



}