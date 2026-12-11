<?php
class ProfilEtParametreRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById(int $userId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, nom, prenom, email
             FROM user
             WHERE id = :id
             LIMIT 1'
        );
        $statement->execute([':id' => $userId]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    public function emailExistsForAnotherUser(string $email, int $userId): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT 1
             FROM user
             WHERE email = :email AND id <> :id
             LIMIT 1'
        );
        $statement->execute([
            ':email' => $email,
            ':id' => $userId
        ]);

        return (bool) $statement->fetchColumn();
    }

    public function updateProfile(int $userId, string $nom, string $email): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE user
             SET nom = :nom,
                 username = TRIM(:nom || \' \' || prenom),
                 email = :email
             WHERE id = :id'
        );
        $statement->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':id' => $userId
        ]);

        return $statement->rowCount() === 1;
    }
}