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
        $user = self::$collection
            ->find(['email' => $email]);
        return  $user->toArray();
    }

    final public function findById(string|ObjectId $_id): ?array
    {
        return self::$collection
            ->find(['_id' => $_id instanceof ObjectId ? $_id : new ObjectId($_id)])
            ->toArray();
    }

    public function createAndGet(string $name, string $email, string $password)
    {

        $email = strtolower(trim($email));

        if ($this->findByEmail($email) !== [])
            throw new RuntimeException('El usuario ya existe');

        $response = self::$collection->insertOne([
            'name' => trim($name),
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return $this->findById($response->getInsertedId());

    }


}