<?php
class CommandeRepository
{
    private $pdo;
    private $clientRepository;

    public function __construct(PDO $pdo, ClientRepository $clientRepository)
    {
        $this->pdo = $pdo;
        $this->clientRepository = $clientRepository;
    }

    public function createFromCart(string $nom, string $contact, array $items): int
    {
        if ($items === []) {
            throw new InvalidArgumentException('Le panier ne peut pas être vide.');
        }

        foreach ($items as $productId => $quantity) {
            if ((int) $productId < 1 || (int) $quantity < 1) {
                throw new InvalidArgumentException('Les produits et quantités du panier sont invalides.');
            }
        }

        $this->pdo->beginTransaction();

        try {
            $clientId = $this->clientRepository->create($nom, $contact);
            $statusStatement = $this->pdo->prepare(
                'SELECT id FROM statutCommande WHERE code = :code'
            );
            $statusStatement->execute([':code' => 'en_attente']);
            $statusId = $statusStatement->fetchColumn();
            if ($statusId === false) {
                throw new RuntimeException('Le statut « En attente » n’est pas initialisé.');
            }

            $statement = $this->pdo->prepare(
                'INSERT INTO commande (idClient, idStatut)
                 VALUES (:idClient, :idStatut)'
            );
            $statement->execute([
                ':idClient' => $clientId,
                ':idStatut' => (int) $statusId
            ]);
            $commandeId = (int) $this->pdo->lastInsertId();

            $productPriceStatement = $this->pdo->prepare(
                'SELECT prix
                 FROM produit
                 WHERE id = :id AND deleted_at IS NULL'
            );
            $lineStatement = $this->pdo->prepare(
                'INSERT INTO ligneCommande (idCommande, idProduit, quantite, prixUnitaire)
                 VALUES (:idCommande, :idProduit, :quantite, :prixUnitaire)'
            );
            foreach ($items as $productId => $quantity) {
                $productPriceStatement->execute([':id' => (int) $productId]);
                $unitPrice = $productPriceStatement->fetchColumn();
                if ($unitPrice === false) {
                    throw new DomainException('Un produit du panier n’est plus disponible.');
                }

                $lineStatement->execute([
                    ':idCommande' => $commandeId,
                    ':idProduit' => (int) $productId,
                    ':quantite' => (int) $quantity,
                    ':prixUnitaire' => (float) $unitPrice
                ]);
            }

            $this->pdo->commit();

            return $commandeId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    public function findAll(
        string $search = '',
        string $status = '',
        string $dateFrom = '',
        string $dateTo = '',
        string $sort = 'dateCommande',
        string $direction = 'desc'
    ): array
    {
        $sortColumns = [
            'id' => 'c.id',
            'dateCommande' => 'c.dateCommande',
            'nomClient' => 'cl.nom',
            'contactClient' => 'cl.contact',
            'statut' => 'sc.libelle',
            'nombreProduits' => 'nombreProduits',
            'total' => 'total'
        ];
        $sortColumn = $sortColumns[$sort] ?? $sortColumns['dateCommande'];
        $sortDirection = strtolower($direction) === 'asc' ? 'ASC' : 'DESC';
        $conditions = ['c.deleted_at IS NULL'];
        $parameters = [];

        if ($search !== '') {
            $conditions[] = "(CAST(c.id AS TEXT) LIKE :searchId
                OR cl.nom LIKE :searchName
                OR cl.contact LIKE :searchContact
                OR sc.libelle LIKE :searchStatus
                OR EXISTS (
                    SELECT 1
                    FROM ligneCommande AS searchLine
                    INNER JOIN produit AS searchProduct ON searchProduct.id = searchLine.idProduit
                    WHERE searchLine.idCommande = c.id
                      AND searchProduct.nom LIKE :searchProduct
                ))";
            $searchTerm = '%' . $search . '%';
            $parameters[':searchId'] = $searchTerm;
            $parameters[':searchName'] = $searchTerm;
            $parameters[':searchContact'] = $searchTerm;
            $parameters[':searchStatus'] = $searchTerm;
            $parameters[':searchProduct'] = $searchTerm;
        }

        if ($status !== '') {
            $conditions[] = 'sc.libelle = :status';
            $parameters[':status'] = $status;
        }
        if ($dateFrom !== '') {
            $conditions[] = 'date(c.dateCommande) >= :dateFrom';
            $parameters[':dateFrom'] = $dateFrom;
        }
        if ($dateTo !== '') {
            $conditions[] = 'date(c.dateCommande) <= :dateTo';
            $parameters[':dateTo'] = $dateTo;
        }

        $where = $conditions === [] ? '' : 'WHERE ' . implode(' AND ', $conditions);
        $statement = $this->pdo->prepare(
            "SELECT c.id, c.dateCommande, sc.libelle AS statut,
                    cl.nom AS nomClient, cl.contact AS contactClient,
                    COUNT(lc.id) AS nombreLignes,
                    COALESCE(SUM(lc.quantite), 0) AS nombreProduits,
                    COALESCE(SUM(lc.quantite * lc.prixUnitaire), 0) AS total
             FROM commande c
             INNER JOIN client cl ON cl.id = c.idClient
             INNER JOIN statutCommande sc ON sc.id = c.idStatut
             LEFT JOIN ligneCommande lc ON lc.idCommande = c.id
             {$where}
             GROUP BY c.id
             ORDER BY {$sortColumn} {$sortDirection}, c.id DESC"
        );
        $statement->execute($parameters);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findDeleted(): array
    {
        return $this->pdo->query(
            'SELECT c.id, c.dateCommande, c.deleted_at, sc.libelle AS statut,
                    cl.nom AS nomClient, cl.contact AS contactClient,
                    COALESCE(SUM(lc.quantite), 0) AS nombreProduits,
                    COALESCE(SUM(lc.quantite * lc.prixUnitaire), 0) AS total
             FROM commande c
             INNER JOIN client cl ON cl.id = c.idClient
             INNER JOIN statutCommande sc ON sc.id = c.idStatut
             LEFT JOIN ligneCommande lc ON lc.idCommande = c.id
             WHERE c.deleted_at IS NOT NULL
             GROUP BY c.id
             ORDER BY c.deleted_at DESC, c.id DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function softDelete(int $orderId): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE commande
             SET deleted_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL'
        );
        $statement->execute([':id' => $orderId]);

        return $statement->rowCount() > 0;
    }

    public function restore(int $orderId): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE commande
             SET deleted_at = NULL
             WHERE id = :id AND deleted_at IS NOT NULL'
        );
        $statement->execute([':id' => $orderId]);

        return $statement->rowCount() > 0;
    }

    public function permanentlyDelete(int $orderId): bool
    {
        $this->pdo->beginTransaction();

        try {
            $deletedOrder = $this->pdo->prepare(
                'SELECT 1 FROM commande WHERE id = :id AND deleted_at IS NOT NULL'
            );
            $deletedOrder->execute([':id' => $orderId]);
            if ($deletedOrder->fetchColumn() === false) {
                $this->pdo->rollBack();
                return false;
            }

            $deleteLines = $this->pdo->prepare(
                'DELETE FROM ligneCommande WHERE idCommande = :id'
            );
            $deleteLines->execute([':id' => $orderId]);

            $deleteOrder = $this->pdo->prepare(
                'DELETE FROM commande WHERE id = :id AND deleted_at IS NOT NULL'
            );
            $deleteOrder->execute([':id' => $orderId]);
            if ($deleteOrder->rowCount() !== 1) {
                throw new RuntimeException('La commande à supprimer définitivement a disparu.');
            }

            $this->pdo->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    public function findStatuses(): array
    {
        return $this->pdo->query(
            'SELECT libelle FROM statutCommande ORDER BY id'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public function updatePendingStatus(int $orderId, string $statusCode): bool
    {
        if (!in_array($statusCode, ['validee', 'refusee'], true)) {
            throw new InvalidArgumentException('Le statut demandé n’est pas autorisé.');
        }

        $statusStatement = $this->pdo->prepare(
            'SELECT id FROM statutCommande WHERE code = :code'
        );
        $statusStatement->execute([':code' => $statusCode]);
        $statusId = $statusStatement->fetchColumn();
        if ($statusId === false) {
            throw new RuntimeException('Le statut demandé n’est pas initialisé.');
        }

        $statement = $this->pdo->prepare(
            "UPDATE commande
             SET idStatut = :idStatut
             WHERE id = :id
               AND deleted_at IS NULL
               AND idStatut = (SELECT id FROM statutCommande WHERE code = 'en_attente')"
        );
        $statement->execute([
            ':idStatut' => (int) $statusId,
            ':id' => $orderId
        ]);

        return $statement->rowCount() === 1;
    }
}
