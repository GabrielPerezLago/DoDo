<?php

namespace App\Models;
use App\Database\MongoConnect;
use App\Utils\DoDoUtils;
use MongoDB\Collection;
use MongoDB\BSON\ObjectId;


class Proyect
{
    private const DOC_NAME = 'proyects';
    private static ?Collection $collection = null;


    public function __construct()
    {
        self::$collection = MongoConnect::db()
                ->selectCollection(self::DOC_NAME);
    }

    public function getAll(): ?array
    {
        $proyects = self::$collection->find([]);
        return $proyects->toArray() ?? null;
    }

    public function innerColabToProyect(string $pryectId, string $email): bool
    {
        $filter = ['_id' => new ObjectId((string)$pryectId)];

        $query = [
            '$addToSet' => [
                'colabs' => strtolower(trim($email))
            ]
        ];

        $resp = self::$collection->updateOne($filter, $query);

        return $resp->getModifiedCount() > 0;
    }


    public function findById(string $_id): array
    {
        $tasks = self::$collection->findOne(['_id' => new ObjectId($_id)]);
        return DoDoUtils::document_to_array($tasks);
    }


}