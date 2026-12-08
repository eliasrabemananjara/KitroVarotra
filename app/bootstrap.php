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

    $userColumns = $pdo->query('PRAGMA table_info(user)')->fetchAll(PDO::FETCH_COLUMN, 1);
    $columnsToAdd = [
        'nom' => "VARCHAR(100) NOT NULL DEFAULT ''",
        'prenom' => "VARCHAR(100) NOT NULL DEFAULT ''",
        'telephone' => "VARCHAR(15) NOT NULL DEFAULT ''"
    ];

    foreach ($columnsToAdd as $column => $definition) {
        if (!in_array($column, $userColumns, true)) {
            $pdo->exec("ALTER TABLE user ADD COLUMN {$column} {$definition}");
        }
    }

    $seedPath = __DIR__ . '/../database/seed.sql';
    $seed = file_get_contents($seedPath);

    if ($seed === false) {
        throw new RuntimeException('Unable to read the SQLite database seed.');
    }

    $pdo->exec($seed);
});

Flight::db();

Flight::set('flight.base_url', '/');
Flight::set('flight.views.path', __DIR__ . '/views');

require_once __DIR__ . '/routes.php';
