<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Controllers\TaskController;


if (!isset($_GET['action'])) {
    response(400, ['No Actions Sended']);
}

$action = $_GET['action'];


try
{
    $controller = new TaskController();

    if ($action === 'list' && isset($_GET['proyect']))
    {
        $tasks = $controller->listByProyect((string) $_GET['proyect']);
        response(200, [
            'ok' => true,
            'tasks' => $tasks
        ]);
    }


    if ($action === 'update-type' && (isset($_GET['task']) && isset($_GET['type'])))
    {
        echo 'Entra en el update';
        $resp = $controller->updateType((string) $_GET['task'], (string) $_GET['type']);

        if (array_key_exists('200', $resp))

           response(200, ['ok' => true, 'body' => $resp]);
        else
            response(404, ['ok' => false, 'body' => $resp]);

    }

    response(400, ['error' => 'nuguna accion requerida']);
}
catch (\Exception $ex)
{
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $ex->getMessage()
    ]);
}

function response(int $code, array $body)
{
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}