<?php

ob_start();
    require_once __DIR__ . "/../vendor/autoload.php";
    require_once __DIR__ . "/../src/pages/Router.php";
    use src\pages\Router;

    $router = new Router();


    $page = '/proyect';

?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link rel="stylesheet" href="public/css/index.css">
    <title>DoDo</title>
</head>
<body>
    <header class="header-container p-4 text-white">
        <h1>
            DoDo
        </h1>
        <nav class="navigation sp-2 mx-2">
            <a href="" class="nav-item">Inicio</a>
            <a href="" class="nav-item">Proyectos</a>
            <a href="" class="nav-item">Login</a>
        </nav>
    </header>
    <main class="">
        <?php echo  $router->go($page); ?>
    </main>
</body>
</html>