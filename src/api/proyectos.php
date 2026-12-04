<?php
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    require_once __DIR__ . '/../../vendor/autoload.php';



    use App\Controllers\ProyectController;

try
{
    $controller = new ProyectController();
    $proyectos= $controller->list();


    echo json_encode([
        'ok' => true,
        'data' => $proyectos
    ]);
}
catch (\Exception $e)
{
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage()
    ]);
}












