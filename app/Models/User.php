<?php

namespace App\Models;

use App\Database\MongoConnect;
use MongoDB\Collection;

class User
{
    private const DOC_NAME = "users";
    private static ?Collection $collection = null;

    public function __construct()
    {
        self::$collection = MongoConnect
            ::db()
            ->selectCollection(self::DOC_NAME);
    }


    public function findByEmail(string $email): array
    {
        return self::$collection
            ->findOne(['email' => $email])
            ->toArray();
    }



    private static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }


}