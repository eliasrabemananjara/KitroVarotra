<?php
class DashboardRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // commande du jour
    public function findTodaysOrders(): array
    {
        $statement = $this->pdo->query(
            "SELECT c.id, c.dateCommande, sc.libelle AS statut,
                    cl.nom AS nomClient,
                    COALESCE(SUM(lc.quantite), 0) AS nombreProduits,
                    COALESCE(SUM(lc.quantite * lc.prixUnitaire), 0) AS total
             FROM commande c
             INNER JOIN client cl ON cl.id = c.idClient
             INNER JOIN statutCommande sc ON sc.id = c.idStatut
             LEFT JOIN ligneCommande lc ON lc.idCommande = c.id
             WHERE c.deleted_at IS NULL
               AND date(c.dateCommande) = date('now')
             GROUP BY c.id
             ORDER BY c.dateCommande DESC, c.id DESC"
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}