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

    public function login(string $email, string $password): ?string
    {
        if (self::$model == null)
            throw new RuntimeException('Error al intentar conectar a la base de datos.');

        if (!self::isEmailValid($email))
            return 'El email no es valido';


        $user = self::$model->findByEmail($email);

        print_r($user);
        if (!$user || $user === null)
            return 'El usuario no existe';

        if (!password_verify($password, $user['password']))
            return 'La contraseña no es valida';

        session_regenerate_id(true);

        $_SESSION['id'] = $user['_id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['name'] = $user['name'];
        return null;

    }

    public function register(string $name, string $email, string $password): ?string
    {
        if (!self::isEmailValid($email)) return 'El email no es valido';

        $user = self::$model->findByEmail($email);
        if ($user !== []) return 'El usuario ya existe';

        $user = self::$model
            ->createAndGet($name, $email, $password);
        if ($user === [] || $user === null) return 'No Se ha podido crear el usuario';

        print_r($user);

        session_regenerate_id(true);

        $_SESSION['email'] = $user[0]['email'] ?? '';
        $_SESSION['id'] = (string) $user[0]['_id']?? '';
        $_SESSION['name'] = $user[0]['name'] ?? '';

        return null;
    }

    public function list(string $user)
    {
        return self::$model->listWhereImNot($user);
    }


    private static function isEmailValid(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    
}