<?php

namespace App\Models;

use App\Database\MongoConnect;
use App\Utils\DoDoUtils;
use MongoDB\Collection;
use MongoDB\BSON\ObjectId;

class Task
{
    private const DOC_NAME = 'tasks';
    private static ?Collection $collection = null;

    public function __construct()
    {
        self::$collection = MongoConnect::db()
            ->selectCollection(self::DOC_NAME);
    }


    public function findByProyectId(string $_id): ?array
    {
        $tasks = self::$collection->find(
            ['proyect' => $_id],
            ['sort' => ['type' => -1]]
        );
        return $tasks->toArray() ?? null;
    }

    public function findById(string $_id): array
    {
        $tasks = self::$collection->findOne(['_id' => new ObjectId($_id)]);
        return DoDoUtils::document_to_array($tasks);
    }


    public function updateTypeTask(string $_id, string $type): bool
    {
        $updated = self::$collection->updateOne(['_id' => new ObjectId($_id)], ['$set' => ['type' => $type]]);
        return $updated->getModifiedCount() > 0;
    }

}