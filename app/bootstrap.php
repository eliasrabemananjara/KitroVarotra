<?php
require_once __DIR__ . '/config.php';

function migrateCommandeClient(PDO $pdo): void
{
    $columns = $pdo->query('PRAGMA table_info(commande)')->fetchAll(PDO::FETCH_COLUMN, 1);
    if (!in_array('idUser', $columns, true) || in_array('idClient', $columns, true)) {
        return;
    }

    $pdo->exec('PRAGMA foreign_keys = OFF');

    try {
        $pdo->beginTransaction();

        $legacyCommands = $pdo->query(
            'SELECT DISTINCT c.idUser, u.id AS userId, u.nom, u.telephone
             FROM commande c
             LEFT JOIN user u ON u.id = c.idUser'
        )->fetchAll();
        $insertClient = $pdo->prepare('INSERT INTO client (nom, contact) VALUES (:nom, :contact)');
        $clientIdsByUser = [];

        foreach ($legacyCommands as $legacyCommand) {
            if ($legacyCommand['userId'] === null) {
                throw new RuntimeException(
                    'Cannot migrate a command because its associated user does not exist.'
                );
            }

            $insertClient->execute([
                ':nom' => $legacyCommand['nom'],
                ':contact' => $legacyCommand['telephone']
            ]);
            $clientIdsByUser[(int) $legacyCommand['idUser']] = (int) $pdo->lastInsertId();
        }

        $pdo->exec(
            'CREATE TABLE commande_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                idClient INTEGER NOT NULL,
                dateCommande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                statut VARCHAR(50) NOT NULL,
                CONSTRAINT fk_client FOREIGN KEY (idClient) REFERENCES client(id)
            )'
        );

        $insertCommand = $pdo->prepare(
            'INSERT INTO commande_new (id, idClient, dateCommande, statut)
             VALUES (:id, :idClient, :dateCommande, :statut)'
        );
        $commands = $pdo->query(
            'SELECT id, idUser, dateCommande, statut FROM commande'
        )->fetchAll();

        foreach ($commands as $command) {
            $insertCommand->execute([
                ':id' => $command['id'],
                ':idClient' => $clientIdsByUser[(int) $command['idUser']],
                ':dateCommande' => $command['dateCommande'],
                ':statut' => $command['statut']
            ]);
        }

        $pdo->exec('DROP TABLE commande');
        $pdo->exec('ALTER TABLE commande_new RENAME TO commande');
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    } finally {
        $pdo->exec('PRAGMA foreign_keys = ON');
    }
}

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

    migrateCommandeClient($pdo);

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
