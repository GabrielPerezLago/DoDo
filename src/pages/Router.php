<?php

namespace src\pages;
class Router
{
    private array $routes;

    public function __construct()
    {
        $this->routes = [
            '/' => __DIR__ .'/home.page.php',
            '/login' =>  __DIR__ . '/login.page.php',
            '/table' =>  __DIR__ . '/table.page.php',
            '/share' => __DIR__ . '/share.page.php',
            '/logout' => __DIR__ . '/logout.php'
        ];

    }

    public function go(string $path)
    {
        $filter = self::doFilter($path);

        if ($filter) $path = $filter;

        $direction = trim($this->routes[$path]);

        if ($direction && file_exists($direction))
        {
            ob_start();
            include $direction;
            return ob_get_clean();
        }

        return '<h4>404 Pagina No Acesible</h4>';


    }


    private static function doFilter(string $path): string|false
    {
        $sessionFilter = self::sessionInitFilter($path);
        if ($sessionFilter  !== false) return $sessionFilter;

        return false;
    }

    private static function sessionInitFilter(string $path): string|false
    {
        if ($path === '') return false;

        if (session_status() === PHP_SESSION_NONE) return false;
        else $session = isset($_SESSION['email']) ;

        if (!$session)
            return '/login';
        else
            return $path;
    }

}