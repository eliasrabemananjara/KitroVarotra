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

function migrateCommandeStatus(PDO $pdo): void
{
    $columns = $pdo->query('PRAGMA table_info(commande)')->fetchAll(PDO::FETCH_COLUMN, 1);
    if (in_array('idStatut', $columns, true)) {
        return;
    }
    if (!in_array('statut', $columns, true) || !in_array('idClient', $columns, true)) {
        throw new RuntimeException('The commande table cannot be migrated to status identifiers.');
    }

    $statusCodes = [
        'en attente' => 'en_attente',
        'en_attente' => 'en_attente',
        'validée' => 'validee',
        'validé' => 'validee',
        'valider' => 'validee',
        'refusée' => 'refusee',
        'refusé' => 'refusee',
        'refuser' => 'refusee'
    ];
    $statusIds = $pdo->query(
        'SELECT code, id FROM statutCommande'
    )->fetchAll(PDO::FETCH_KEY_PAIR);
    $commands = $pdo->query(
        'SELECT id, idClient, dateCommande, statut FROM commande'
    )->fetchAll(PDO::FETCH_ASSOC);
    $migratedCommands = [];

    foreach ($commands as $command) {
        $statusLabel = mb_strtolower(trim((string) $command['statut']), 'UTF-8');
        $statusCode = $statusCodes[$statusLabel] ?? null;
        if ($statusCode === null || !isset($statusIds[$statusCode])) {
            throw new RuntimeException(
                'Cannot migrate an order with unknown status: ' . $command['statut']
            );
        }

        $migratedCommands[] = [
            'id' => $command['id'],
            'idClient' => $command['idClient'],
            'dateCommande' => $command['dateCommande'],
            'idStatut' => (int) $statusIds[$statusCode]
        ];
    }

    $pdo->exec('PRAGMA foreign_keys = OFF');

    try {
        $pdo->beginTransaction();
        $pdo->exec(
            'CREATE TABLE commande_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                idClient INTEGER NOT NULL,
                dateCommande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                idStatut INTEGER NOT NULL,
                CONSTRAINT fk_client FOREIGN KEY (idClient) REFERENCES client(id),
                CONSTRAINT fk_statut_commande FOREIGN KEY (idStatut) REFERENCES statutCommande(id)
            )'
        );
        $insertCommand = $pdo->prepare(
            'INSERT INTO commande_new (id, idClient, dateCommande, idStatut)
             VALUES (:id, :idClient, :dateCommande, :idStatut)'
        );
        foreach ($migratedCommands as $command) {
            $insertCommand->execute([
                ':id' => $command['id'],
                ':idClient' => $command['idClient'],
                ':dateCommande' => $command['dateCommande'],
                ':idStatut' => $command['idStatut']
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

function migrateCommandeLinePrice(PDO $pdo): void
{
    $columns = $pdo->query('PRAGMA table_info(ligneCommande)')->fetchAll(PDO::FETCH_COLUMN, 1);
    if (in_array('prixUnitaire', $columns, true)) {
        return;
    }

    $lines = $pdo->query(
        'SELECT lc.id, lc.idCommande, lc.idProduit, lc.quantite, p.prix AS prixUnitaire
         FROM ligneCommande lc
         LEFT JOIN produit p ON p.id = lc.idProduit'
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach ($lines as $line) {
        if ($line['prixUnitaire'] === null) {
            throw new RuntimeException(
                'Cannot migrate an order line because its product does not exist.'
            );
        }
    }

    $pdo->exec('PRAGMA foreign_keys = OFF');

    try {
        $pdo->beginTransaction();
        $pdo->exec(
            'CREATE TABLE ligneCommande_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                idCommande INTEGER NOT NULL,
                idProduit INTEGER NOT NULL,
                quantite INTEGER NOT NULL,
                prixUnitaire DECIMAL(10, 2) NOT NULL,
                CONSTRAINT fk_commande FOREIGN KEY (idCommande) REFERENCES commande(id),
                CONSTRAINT fk_produit FOREIGN KEY (idProduit) REFERENCES produit(id)
            )'
        );
        $insertLine = $pdo->prepare(
            'INSERT INTO ligneCommande_new (id, idCommande, idProduit, quantite, prixUnitaire)
             VALUES (:id, :idCommande, :idProduit, :quantite, :prixUnitaire)'
        );
        foreach ($lines as $line) {
            $insertLine->execute([
                ':id' => $line['id'],
                ':idCommande' => $line['idCommande'],
                ':idProduit' => $line['idProduit'],
                ':quantite' => $line['quantite'],
                ':prixUnitaire' => $line['prixUnitaire']
            ]);
        }

        $pdo->exec('DROP TABLE ligneCommande');
        $pdo->exec('ALTER TABLE ligneCommande_new RENAME TO ligneCommande');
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

function migrateDeletedAt(PDO $pdo): void
{
    foreach (['produit', 'commande', 'client'] as $table) {
        $columns = $pdo->query(
            "PRAGMA table_info({$table})"
        )->fetchAll(PDO::FETCH_COLUMN, 1);
        if (!in_array('deleted_at', $columns, true)) {
            $pdo->exec("ALTER TABLE {$table} ADD COLUMN deleted_at TEXT NULL");
        }
    }
}

function migrateProductImages(PDO $pdo): void
{
    $imagesByProduct = [
        'Derby classique' => 'Gemini_Generated_Image_9ikrn79ikrn79ikr (1).jpeg',
        'Mocassin cuir' => 'Mocassin cuir.jpeg',
        'Basket urbaine' => 'Basket urbaine.jpeg',
        'Escarpin elegance' => 'Gemini_Generated_Image_npn4hqnpn4hqnpn4 (2).jpeg',
        'Sandale ete' => 'Gemini_Generated_Image_npn4hqnpn4hqnpn4 (3).jpeg',
        'Ballerine confort' => 'Gemini_Generated_Image_npn4hqnpn4hqnpn4 (1).jpeg',
        'Basket enfant' => 'Chaussure scolaire.jpeg',
        'Sandale enfant' => 'Sandale enfant.jpeg',
        'Chaussure scolaire' => 'Chaussure scolaire.jpeg',
        'Running active' => 'Basket urbaine.jpeg',
        'Basket entrainement' => 'Gemini_Generated_Image_npn4hqnpn4hqnpn4 (1).jpeg',
        'Chaussure de randonnee' => 'Basket urbaine.jpeg'
    ];
    $updateImage = $pdo->prepare(
        "UPDATE produit SET image = :image
         WHERE nom = :nom AND image LIKE 'https://placehold.co/%'"
    );

    foreach ($imagesByProduct as $productName => $imageName) {
        $updateImage->execute([
            ':image' => $imageName,
            ':nom' => $productName
        ]);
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
    migrateProductImages($pdo);
    migrateCommandeStatus($pdo);
    migrateCommandeLinePrice($pdo);
    migrateDeletedAt($pdo);
});

Flight::db();

Flight::set('flight.base_url', '/');
Flight::set('flight.views.path', __DIR__ . '/views');

require_once __DIR__ . '/routes.php';
