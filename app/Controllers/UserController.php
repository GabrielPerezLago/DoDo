<?php

namespace App\Controllers;

use App\Models\User;
use http\Exception\RuntimeException;

class UserController
{
    private static ?User $model = null;

    public function __construct()
    {
        self::$model = new User();
    }

    public function login(string $email, string $password): ?array
    {
        if (self::$model == null)
            throw new RuntimeException('Error al intentar conectar a la base de datos.');

        if (!self::isEmailValid($email))
            return ['email' => 'El email no es valido'];


        $user = self::$model->findByEmail($email);

        if (!$user || $user === null)
            return ['email' => 'El usuario no existe '];

        if (!password_verify($password, $user['password']))
            return ['password' => 'La contraseña no es valida'];

        if (session_status() === PHP_SESSION_NONE)
            session_start();
        else
            session_regenerate_id(true);

        $_SESSION['id'] = $user['id'];
        $_SESSION['email'] = $user['email'];



        return null;

    }

    public function register(string $name, string $email, string $password)
    {
        $user = self::$model->findByEmail($email);
        if ($user !== []) return;

        $user = self::$model
            ->createAndGet($name, $email, $password);
        if (is_null($user)) return;

        session_status() === PHP_SESSION_NONE
            ? session_start()
            : session_regenerate_id(true);

        $_SESSION['rol'] = $user['rol'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_id'] = $user['_id'];
        $_SESSION['username'] = $user['name'];
    }


    private static function isEmailValid(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

}