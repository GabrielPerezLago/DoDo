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

    public function updateType(string $_id, string $type): array
    {
        if (self::$task->findById($_id)  === []) return ['404' => 'La tarea no existe'];

        $updated = self::$task->updateTypeTask($_id, $type);

        return $updated ? ['200' => 'La tarea ha sido editada'] : ['404' => 'No se ha podido editar la tarea'];
    }
}