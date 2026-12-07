<?php

namespace App\Controllers;

use App\Models\Task;

class TaskController
{
    private static ?Task $task = null;

    public function __construct()
    {
        self::$task = new Task();
    }

    public function listByProyect(string $_id): ?array
    {
        return self::$task->findByProyectId($_id);
    }
}