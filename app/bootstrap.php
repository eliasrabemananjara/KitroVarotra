<?php
require_once __DIR__ . '/config.php';

Flight::register('db', 'PDO', array(
    'sqlite:' . DB_PATH,
    null,
    null,
    array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    )
), function (PDO $pdo) {
    $schemaPath = __DIR__ . '/../database/schema.sql';
    $schema = file_get_contents($schemaPath);

    if ($schema === false) {
        throw new RuntimeException('Unable to read the SQLite database schema.');
    }

    $pdo->exec($schema);
});

Flight::db();

Flight::set('flight.views.path', __DIR__ . '/views');

require_once __DIR__ . '/routes.php';
