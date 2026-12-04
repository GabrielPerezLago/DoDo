<?php

namespace App\Database;

use http\Exception\RuntimeException;
use MongoDB\Client;
use MongoDB\Database;

class MongoConnect
{
    private static ?Client $client = null;

    public static function db(): Database
    {
        $uri = getenv('MONGO_URI') ?? '';
        $dbName = getenv('MONGO_DB_NAME') ?? '';

        if ($uri === '')
            throw new RuntimeException('no se puede acceder a la base de datos');

        if (self::$client === null)
            self::$client = new Client($uri);

        return self::$client->getDatabase($dbName);
    }
}