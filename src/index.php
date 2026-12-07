<?php

ob_start();
session_start();
    require_once __DIR__ . "/../vendor/autoload.php";
    require_once __DIR__ . "/../src/pages/Router.php";
    use src\pages\Router;


    if (!isset($_SESSION['email']) || $_SESSION['email'] === '')
        $page = '/login';
    else if (isset($_GET['page'] ) && $_GET['page'] !== '')
        $page = $_GET['page'];
    else
        $page = '/';

    $router = new Router();
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            <a href="?page=/" class="nav-item">Proyectos</a>
            <a href="" class="nav-item">Login</a>
            <a href="" class="nav-item"><?php echo isset($_SESSION['name']) ? $_SESSION['name'] ?? 'Invitado' : ''; ?></a>
        </nav>
    </header>
    <main class="">
        <?php echo  $router->go($page); ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>