<?php
    class ProduitsRepository {
        private $pdo;
        public function __construct(PDO $pdo) { $this->pdo = $pdo; }

        public function findAllProducts(
            string $search = '',
            ?int $categoryId = null,
            string $sort = 'nom',
            string $direction = 'asc'
        ): array {
            $sortColumns = [
                'nom' => 'p.nom',
                'categorie' => 'c.libelle',
                'prix' => 'p.prix'
            ];
            $sortColumn = $sortColumns[$sort] ?? $sortColumns['nom'];
            $sortDirection = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';
            $conditions = [];
            $parameters = [];

            if ($search !== '') {
                $conditions[] = '(p.nom LIKE :searchName OR p.description LIKE :searchDescription
                    OR c.libelle LIKE :searchCategory)';
                $searchTerm = '%' . $search . '%';
                $parameters[':searchName'] = $searchTerm;
                $parameters[':searchDescription'] = $searchTerm;
                $parameters[':searchCategory'] = $searchTerm;
            }

            if ($categoryId !== null) {
                $conditions[] = 'p.idCategorie = :categoryId';
                $parameters[':categoryId'] = $categoryId;
            }

            $where = $conditions === [] ? '' : 'WHERE ' . implode(' AND ', $conditions);
            $statement = $this->pdo->prepare("
                SELECT
                    p.id,
                    p.nom,
                    p.image,
                    p.prix,
                    p.description,
                    c.libelle AS categorie
                FROM produit AS p
                INNER JOIN categorie AS c ON c.id = p.idCategorie
                {$where}
                ORDER BY {$sortColumn} {$sortDirection}, p.id ASC
            ");
            $statement->execute($parameters);

            return $statement->fetchAll(PDO::FETCH_ASSOC);
        }

        public function findById(int $id): ?array {
            $statement = $this->pdo->prepare("
                SELECT id, idCategorie, nom, image, prix, description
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

        public function findAllCategories(): array {
            $statement = $this->pdo->query("
                SELECT id, libelle
                FROM categorie
                ORDER BY libelle
            ");

            return $statement->fetchAll(PDO::FETCH_ASSOC);
        }

        public function createProduit(
            int $idCategorie,
            string $nom,
            string $image,
            float $prix,
            ?string $description
        ): int {
            $statement = $this->pdo->prepare("
                INSERT INTO produit (idCategorie, nom, image, prix, description)
                VALUES (:idCategorie, :nom, :image, :prix, :description)
            ");
            $statement->execute([
                ':idCategorie' => $idCategorie,
                ':nom' => $nom,
                ':image' => $image,
                ':prix' => $prix,
                ':description' => $description
            ]);

            return (int) $this->pdo->lastInsertId();
        }

        public function updateProduit(
            int $id,
            int $idCategorie,
            string $nom,
            string $image,
            float $prix,
            ?string $description
        ): bool {
            $statement = $this->pdo->prepare("
                UPDATE produit
                SET idCategorie = :idCategorie,
                    nom = :nom,
                    image = :image,
                    prix = :prix,
                    description = :description
                WHERE id = :id
            ");
            $statement->execute([
                ':id' => $id,
                ':idCategorie' => $idCategorie,
                ':nom' => $nom,
                ':image' => $image,
                ':prix' => $prix,
                ':description' => $description
            ]);

            return $statement->rowCount() > 0;
        }

        public function deleteProduit(int $id): bool {
            $orderLine = $this->pdo->prepare("
                SELECT 1
                FROM ligneCommande
                WHERE idProduit = :id
                LIMIT 1
            ");
            $orderLine->execute([':id' => $id]);
            if ($orderLine->fetchColumn() !== false) {
                return false;
            }

            $statement = $this->pdo->prepare("
                DELETE FROM produit
                WHERE id = :id
            ");
            $statement->execute([':id' => $id]);

            return $statement->rowCount() > 0;
        }
    }
?>