<?php

if (isset($_SESSION['email']) && isset($_GET['page']) && $_GET['page'] === '/logout') 
{
    session_destroy();
    header('Location: ?page=/login');
    exit();
} else {
    header('Location: ?page=/');
    exit();
}

?>