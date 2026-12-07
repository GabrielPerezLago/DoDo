<?php

namespace App\Models;

use App\Database\MongoConnect;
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

}