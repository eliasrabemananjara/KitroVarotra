<?php
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExists($email) {
    $st = $this->pdo->prepare("SELECT 1 FROM user WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function findByEmail($email) {
    $st = $this->pdo->prepare("
      SELECT u.id, u.email, u.password, u.nom, u.prenom, u.idRole,
             r.roleType
      FROM user u
      INNER JOIN role r ON r.id = u.idRole
      WHERE u.email = ?
      LIMIT 1
    ");
    $st->execute([(string)$email]);
    return $st->fetch();
  }

  public function findRoleByUserId(int $userId): ?string {
    $st = $this->pdo->prepare("
      SELECT r.roleType
      FROM user u
      INNER JOIN role r ON r.id = u.idRole
      WHERE u.id = ?
      LIMIT 1
    ");
    $st->execute([$userId]);
    $role = $st->fetchColumn();

    return $role === false ? null : (string)$role;
  }

  public function create($nom, $prenom, $email, $hash, $telephone) {
    $roleStatement = $this->pdo->prepare("
      SELECT id FROM role WHERE roleType = ? ORDER BY id LIMIT 1
    ");
    $roleStatement->execute(['Utilisateur']);
    $roleId = $roleStatement->fetchColumn();

    if ($roleId === false) {
      throw new RuntimeException("Le rôle 'Utilisateur' n'est pas initialisé.");
    }

    $st = $this->pdo->prepare("
      INSERT INTO user(username, nom, prenom, email, password, telephone, idRole)
      VALUES(?,?,?,?,?,?,?)
    ");
    $st->execute([
      trim((string)$nom . ' ' . (string)$prenom),
      (string)$nom,
      (string)$prenom,
      (string)$email,
      (string)$hash,
      (string)$telephone,
      $roleId
    ]);
    return $this->pdo->lastInsertId();
  }
}
