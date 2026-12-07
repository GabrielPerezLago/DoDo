<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Controllers\TaskController;


try
{
    $controller = new TaskController();

    if (isset($_GET['proyect']))
    {
        $tasks = $controller->listByProyect((string) $_GET['proyect']);
        echo json_encode([
            'ok' => true,
            'tasks' => $tasks
        ]);
    }
}
catch (\Exception $ex)
{
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $ex->getMessage()
    ]);
}