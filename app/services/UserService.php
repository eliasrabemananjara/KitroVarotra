<?php
class UserService {
  private $repo;
  public function __construct(UserRepository $repo) { $this->repo = $repo; }

  public function register(array $values, $plainPassword) {
    $hash = password_hash((string)$plainPassword, PASSWORD_DEFAULT);
    return $this->repo->create(
      $values['nom'], $values['prenom'], $values['email'], $hash, $values['telephone']
    );
  }

  public function authenticate($email, $plainPassword) {
    $user = $this->repo->findByEmail($email);
    if (!$user || !password_verify((string)$plainPassword, $user['password'])) {
      return null;
    }

    return [
      'id' => $user['id'],
      'email' => $user['email'],
      'nom' => $user['nom'],
      'prenom' => $user['prenom'],
      'idRole' => $user['idRole'],
      'role' => $user['roleType']
    ];
  }
}
