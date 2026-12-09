<?php
class DashboardRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findTodaysOrders(): array{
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

    public function findValidatedOrdersForPeriod(
        string $period,
        string $dateFrom = '',
        string $dateTo = ''
    ): array
    {
        $parameters = [];
        switch ($period) {
            case 'today':
                $startDate = "date('now')";
                $endDate = "date('now')";
                break;
            case 'week':
                $startDate = "date('now', 'weekday 0', '-6 days')";
                $endDate = "date('now')";
                break;
            case 'month':
                $startDate = "date('now', 'start of month')";
                $endDate = "date('now')";
                break;
            case 'year':
                $startDate = "date('now', 'start of year')";
                $endDate = "date('now')";
                break;
            case 'custom':
                $startDate = ':dateFrom';
                $endDate = ':dateTo';
                $parameters = [
                    ':dateFrom' => $dateFrom,
                    ':dateTo' => $dateTo
                ];
                break;
            default:
                throw new InvalidArgumentException('La période demandée est invalide.');
        }

        $statement = $this->pdo->prepare(
            "SELECT c.id, c.dateCommande, sc.libelle AS statut,
                    cl.nom AS nomClient,
                    COALESCE(SUM(lc.quantite), 0) AS nombreProduits,
                    COALESCE(SUM(lc.quantite * lc.prixUnitaire), 0) AS total
             FROM commande c
             INNER JOIN statutCommande sc ON sc.id = c.idStatut
             INNER JOIN client cl ON cl.id = c.idClient
             LEFT JOIN ligneCommande lc ON lc.idCommande = c.id
             WHERE c.deleted_at IS NULL
               AND sc.code = 'validee'
               AND date(c.dateCommande) >= {$startDate}
               AND date(c.dateCommande) <= {$endDate}
             GROUP BY c.id
             ORDER BY c.dateCommande DESC, c.id DESC"
        );
        $statement->execute($parameters);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }


}