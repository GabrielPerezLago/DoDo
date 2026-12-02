<?php

namespace App\Models;

use App\Database\MongoConnect;
use MongoDB\Collection;
use MongoDB\BSON\ObjectId;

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

    final public function findById(int $_id): ?array
    {
        return self::$collection->findOne(['_id' => new ObjectId($_id)]);
    }

    public function createAndGet(string $name, string $email, string $password)
    {
        if (self::isCollectionNull()) return null;

        $email = strtolower(trim($email));

        if ($this->findByEmail($email))
            throw new RuntimeException('El usuario ya existe');

        $response = self::$userCollection->insertOne([
            'name' => trim($name),
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return $this->findById($response->getInsertedId());

    }


    private static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }


}