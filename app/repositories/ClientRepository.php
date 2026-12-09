<?php
class ClientRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(string $nom, string $contact): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO client (nom, contact) VALUES (:nom, :contact)'
        );
        $statement->execute([
            ':nom' => $nom,
            ':contact' => $contact
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findActiveById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, nom, contact
             FROM client
             WHERE id = :id AND deleted_at IS NULL
             LIMIT 1'
        );
        $statement->execute([':id' => $id]);
        $client = $statement->fetch(PDO::FETCH_ASSOC);

        return $client === false ? null : $client;
    }

    public function update(int $id, string $nom, string $contact): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE client
             SET nom = :nom, contact = :contact
             WHERE id = :id AND deleted_at IS NULL'
        );
        $statement->execute([
            ':id' => $id,
            ':nom' => $nom,
            ':contact' => $contact
        ]);

        return $statement->rowCount() > 0;
    }

    public function findAllActive(): array
    {
        return $this->pdo->query(
            'SELECT id, nom, contact
             FROM client
             WHERE deleted_at IS NULL
             ORDER BY nom, id'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findDeleted(): array
    {
        return $this->pdo->query(
            'SELECT cl.id, cl.nom, cl.contact, cl.deleted_at,
                    COUNT(c.id) AS nombreCommandes
             FROM client cl
             LEFT JOIN commande c ON c.idClient = cl.id
             WHERE cl.deleted_at IS NOT NULL
             GROUP BY cl.id
             ORDER BY cl.deleted_at DESC, cl.id DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function softDelete(int $id): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE client
             SET deleted_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL'
        );
        $statement->execute([':id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function restore(int $id): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE client
             SET deleted_at = NULL
             WHERE id = :id AND deleted_at IS NOT NULL'
        );
        $statement->execute([':id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function hasOrders(int $id): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT 1 FROM commande WHERE idClient = :id LIMIT 1'
        );
        $statement->execute([':id' => $id]);

        return $statement->fetchColumn() !== false;
    }

    public function permanentlyDelete(int $id): bool
    {
        if ($this->hasOrders($id)) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'DELETE FROM client
             WHERE id = :id AND deleted_at IS NOT NULL'
        );
        $statement->execute([':id' => $id]);

        return $statement->rowCount() > 0;
    }
}
