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
}
