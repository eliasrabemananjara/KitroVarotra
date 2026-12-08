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

        public function findById(int $id): ?array {
            $statement = $this->pdo->prepare("
                SELECT id, nom, image, prix, description
                FROM produit
                WHERE id = :id
                LIMIT 1
            ");
            $statement->execute([':id' => $id]);
            $product = $statement->fetch(PDO::FETCH_ASSOC);

            return $product === false ? null : $product;
        }

        public function findByIds(array $ids): array {
            if ($ids === []) {
                return [];
            }

            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $statement = $this->pdo->prepare("
                SELECT id, nom, image, prix, description
                FROM produit
                WHERE id IN ({$placeholders})
            ");
            $statement->execute(array_values($ids));

            $products = [];
            foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $product) {
                $products[(int) $product['id']] = $product;
            }

            return $products;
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