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

    public function findAll(): array
    {
        return $this->pdo->query(
            'SELECT c.id, c.dateCommande, c.statut,
                    cl.nom AS nomClient, cl.contact AS contactClient,
                    COUNT(lc.id) AS nombreLignes,
                    COALESCE(SUM(lc.quantite), 0) AS nombreProduits,
                    COALESCE(SUM(lc.quantite * p.prix), 0) AS total
             FROM commande c
             INNER JOIN client cl ON cl.id = c.idClient
             LEFT JOIN ligneCommande lc ON lc.idCommande = c.id
             LEFT JOIN produit p ON p.id = lc.idProduit
             GROUP BY c.id
             ORDER BY c.dateCommande DESC, c.id DESC'
        )->fetchAll();
    }
}
