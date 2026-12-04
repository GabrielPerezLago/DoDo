<?php

namespace App\Models;
use App\Database\MongoConnect;
use MongoDB\Collection;
use MongoDB\BSON\ObjectId;


class Proyecto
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


}