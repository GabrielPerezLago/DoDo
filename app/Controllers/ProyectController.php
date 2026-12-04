<?php

namespace App\Controllers;
use App\Models\Proyecto;

class ProyectController
{
    private static ?Proyecto $proyecto = null;
    public function __construct()
    {
        self::$proyecto = new Proyecto();
    }


    public function list(): ?array
    {
        return self::$proyecto->getAll();
    }



}