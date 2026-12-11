<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Controllers\TaskController;




$data = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST')
    $data = json_decode(file_get_contents('php://input'), true) ?? [];


$action = $_GET['action'] 
            ?? $_POST['action'] 
            ?? $data['action'] 
            ?? null;


if ($action === null) 
        response(404, [
            'Errror' => 'No action sended'
        ]);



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


    if ($action === 'update-type' && (isset($data['task']) && isset($data['type'])))
    {
        $resp = $controller->updateType((string) $data['task'], (string) $data['type']);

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