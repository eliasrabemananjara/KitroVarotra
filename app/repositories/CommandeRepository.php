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
            $statement = $this->pdo->prepare(
                'INSERT INTO commande (idClient, statut)
                 VALUES (:idClient, :statut)'
            );
            $statement->execute([
                ':idClient' => $clientId,
                ':statut' => 'En attente'
            ]);
            $commandeId = (int) $this->pdo->lastInsertId();

            $lineStatement = $this->pdo->prepare(
                'INSERT INTO ligneCommande (idCommande, idProduit, quantite)
                 VALUES (:idCommande, :idProduit, :quantite)'
            );
            foreach ($items as $productId => $quantity) {
                $lineStatement->execute([
                    ':idCommande' => $commandeId,
                    ':idProduit' => (int) $productId,
                    ':quantite' => (int) $quantity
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
            'statut' => 'c.statut',
            'nombreProduits' => 'nombreProduits',
            'total' => 'total'
        ];
        $sortColumn = $sortColumns[$sort] ?? $sortColumns['dateCommande'];
        $sortDirection = strtolower($direction) === 'asc' ? 'ASC' : 'DESC';
        $conditions = [];
        $parameters = [];

        if ($search !== '') {
            $conditions[] = "(CAST(c.id AS TEXT) LIKE :searchId
                OR cl.nom LIKE :searchName
                OR cl.contact LIKE :searchContact
                OR c.statut LIKE :searchStatus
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
            $conditions[] = 'c.statut = :status';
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
            "SELECT c.id, c.dateCommande, c.statut,
                    cl.nom AS nomClient, cl.contact AS contactClient,
                    COUNT(lc.id) AS nombreLignes,
                    COALESCE(SUM(lc.quantite), 0) AS nombreProduits,
                    COALESCE(SUM(lc.quantite * p.prix), 0) AS total
             FROM commande c
             INNER JOIN client cl ON cl.id = c.idClient
             LEFT JOIN ligneCommande lc ON lc.idCommande = c.id
             LEFT JOIN produit p ON p.id = lc.idProduit
             {$where}
             GROUP BY c.id
             ORDER BY {$sortColumn} {$sortDirection}, c.id DESC"
        );
        $statement->execute($parameters);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findStatuses(): array
    {
        return $this->pdo->query(
            'SELECT DISTINCT statut FROM commande ORDER BY statut'
        )->fetchAll(PDO::FETCH_COLUMN);
    }
}
