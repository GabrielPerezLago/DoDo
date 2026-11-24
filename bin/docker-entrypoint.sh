#!/bin/sh
set -e

cd /var/www

if [ ! -d vendor/mongodb/mongodb ]; then
    composer require mongodb/mongodb --no-interaction
fi

exec docker-php-entrypoint "$@"