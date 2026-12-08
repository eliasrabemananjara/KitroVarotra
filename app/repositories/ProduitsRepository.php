<?php
    class ProduitsRepository {
        private $pdo;
        public function __construct(PDO $pdo) { $this->pdo = $pdo; }

        // liste produits
        public function findAllProducts(): array {
            $st = $this->pdo->query("
            SELECT
                p.id,
                p.nom,
                p.image,
                p.prix,
                p.description,
                c.libelle AS categorie
            FROM produit AS p
            INNER JOIN categorie AS c ON c.id = p.idCategorie
            ORDER BY p.nom
            ");
            return $st->fetchAll();
        }

        // fiche produit
        public function DetailsProduit(int $id): ?array {
            $requete = $this->pdo->prepare("
                SELECT
                    p.id,
                    p.nom,
                    p.image,
                    p.prix,
                    p.description,
                    c.libelle AS categorie
                FROM produit AS p
                INNER JOIN categorie AS c ON c.id = p.idCategorie
                WHERE p.id = :id
                LIMIT 1
            ");
            $requete->execute(['id' => $id]);
            $produit = $requete->fetch(PDO::FETCH_ASSOC);

            return $produit === false ? null : $produit;
        }
    }
?>