<?php
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    require_once __DIR__ . '/../../vendor/autoload.php';



    use App\Controllers\ProyectController;

    if (!isset($_GET['action']))
        response(404, ['error' => 'Action not send']);

    $action = $_GET['action'];
    
try
{
    $controller = new ProyectController();
    $proyectos= $controller->list();


    if ($action == 'list')
    {
        response(200, [
            'ok' => true,
            'data' => $proyectos
        ]);
    }

    if ($action === 'share' && isset($_GET['proyect'], $_GET['colab']))
    {
        $update = $controller->addColab($_GET['proyect'], $_GET['colab']);
        if ($update)
        {
            response(200, ['body' => $update]);
        } else {
            response(404, ['body' => $update]);
        }
    }
}
catch (\Exception $e)
{
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage()
    ]);
}

function response(int $code, array $body)
{
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}













