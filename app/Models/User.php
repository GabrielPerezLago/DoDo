<?php

namespace App\Models;

use App\Database\MongoConnect;
use MongoDB\Collection;
use MongoDB\BSON\ObjectId;
use MongoDB\Builder\Expression\ObjectToArrayOperator;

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
        $user_document =  self::$collection
            ->findOne(['email' => $email]);
        return self::docToArray($user_document);
    }

    final public function findById(string|ObjectId $_id): ?array
    {
        $user = self::$collection
            ->findOne(['_id' => $_id instanceof ObjectId ? $_id : new ObjectId($_id)]);
        return self::docToArray($user);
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

    public function listWhereImNot(string $user) {
        $cursor = self::$collection->find(
            ['_id' => [
                '$ne' => new ObjectId($user),
                ]
            ],
            [
                'projection' => ['password' => 0],
            ]
        );

        return $cursor->toArray();
    } 

    private static function docToArray($doc): array
    {
        return json_decode(json_encode($doc), true);
    }



}