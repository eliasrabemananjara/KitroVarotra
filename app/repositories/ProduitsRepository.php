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
            $conditions = ['p.deleted_at IS NULL'];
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
                WHERE id = :id AND deleted_at IS NULL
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
                WHERE id IN ({$placeholders}) AND deleted_at IS NULL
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
                WHERE p.id = :id AND p.deleted_at IS NULL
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
                    AND deleted_at IS NULL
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

        public function softDeleteProduit(int $id): bool {
            $statement = $this->pdo->prepare("
                UPDATE produit
                SET deleted_at = CURRENT_TIMESTAMP
                WHERE id = :id AND deleted_at IS NULL
            ");
            $statement->execute([':id' => $id]);

            return $statement->rowCount() > 0;
        }

        public function findDeletedProducts(): array {
            $statement = $this->pdo->query("
                SELECT p.id, p.nom, p.image, p.prix, p.deleted_at, c.libelle AS categorie
                FROM produit AS p
                INNER JOIN categorie AS c ON c.id = p.idCategorie
                WHERE p.deleted_at IS NOT NULL
                ORDER BY p.deleted_at DESC, p.id DESC
            ");

            return $statement->fetchAll(PDO::FETCH_ASSOC);
        }

        public function restoreProduit(int $id): bool {
            $statement = $this->pdo->prepare("
                UPDATE produit
                SET deleted_at = NULL
                WHERE id = :id AND deleted_at IS NOT NULL
            ");
            $statement->execute([':id' => $id]);

            return $statement->rowCount() > 0;
        }

        public function hasOrderLines(int $id): bool {
            $orderLine = $this->pdo->prepare("
                SELECT 1
                FROM ligneCommande
                WHERE idProduit = :id
                LIMIT 1
            ");
            $orderLine->execute([':id' => $id]);

            return $orderLine->fetchColumn() !== false;
        }

        public function permanentlyDeleteProduit(int $id): bool {
            if ($this->hasOrderLines($id)) {
                return false;
            }

            $statement = $this->pdo->prepare("
                DELETE FROM produit
                WHERE id = :id AND deleted_at IS NOT NULL
            ");
            $statement->execute([':id' => $id]);

            return $statement->rowCount() > 0;
        }
    }
?>