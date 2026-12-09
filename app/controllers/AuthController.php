<?php
class AuthController {

  private static $roleLoaded = false;
  private static $currentRole = null;

  private static function permissionMap(): array {
    return [
      'Visiteur' => ['products.view'],
      'Administrateur' => ['*'],
      'Gestionnaire' => [
        'home.view',
        'products.view', 'products.create', 'products.update', 'products.delete',
        'clients.view', 'clients.create', 'clients.update', 'clients.delete',
        'orders.view', 'orders.create', 'orders.update', 'orders.status', 'orders.delete',
        'trash.view', 'trash.restore', 'trash.delete',
        'users.view', 'roles.view', 'dashboard.view'
      ],
      'Utilisateur' => [
        'home.view',
        'products.view',
        'clients.view', 'clients.create', 'clients.update',
        'orders.view', 'orders.create', 'orders.update',
        'personal_dashboard.view'
      ]
    ];
  }

  private static function currentRole(): ?string {
    if (self::$roleLoaded) {
      return self::$currentRole;
    }

    self::$roleLoaded = true;
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }

    $user = $_SESSION['user'] ?? null;
    if (!is_array($user)) {
      return null;
    }
    $userId = filter_var($user['id'] ?? null, FILTER_VALIDATE_INT);
    if ($userId === false || $userId < 1) {
      $_SESSION = [];
      return null;
    }

    $role = (new UserRepository(Flight::db()))->findRoleByUserId($userId);
    if ($role === null) {
      $_SESSION = [];
      return null;
    }

    $_SESSION['user']['role'] = $role;
    self::$currentRole = $role;
    return self::$currentRole;
  }

  public static function can(string $permission): bool {
    $role = self::currentRole();
    if ($role === null) {
      return $permission === 'products.view';
    }

    $permissions = self::permissionMap()[$role] ?? [];
    return in_array('*', $permissions, true)
      || in_array($permission, $permissions, true);
  }

  public static function isAuthenticated(): bool {
    return self::currentRole() !== null;
  }

  public static function currentUser(): ?array {
    $role = self::currentRole();
    if ($role === null) {
      return null;
    }

    $user = $_SESSION['user'];
    return [
      'nom' => (string)($user['nom'] ?? ''),
      'prenom' => (string)($user['prenom'] ?? ''),
      'email' => (string)($user['email'] ?? ''),
      'role' => $role
    ];
  }

  public static function requirePermission(string $permission, bool $api = false): bool {
    if (self::currentRole() === null) {
      if ($api) {
        Flight::response()->status(401);
        Flight::json(['error' => 'Authentification requise.']);
      } else {
        Flight::redirect('/login');
      }
      return false;
    }

    if (!self::can($permission)) {
      Flight::response()->status(403);
      if ($api) {
        Flight::json(['error' => 'Accès refusé.']);
      } else {
        Flight::render('errors/403');
      }
      return false;
    }

    return true;
  }

  public static function logout(): void {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $cookie = session_get_cookie_params();
      setcookie(
        session_name(),
        '',
        time() - 42000,
        $cookie['path'],
        $cookie['domain'],
        $cookie['secure'],
        $cookie['httponly']
      );
    }
    session_destroy();
    self::$roleLoaded = true;
    self::$currentRole = null;

    Flight::redirect('/login');
  }

  public static function showLogin() {
    Flight::render('auth/login', [
      'email' => '',
      'errors' => ['email' => '', 'password' => ''],
      'error' => '',
      'success' => ''
    ]);
  }

  public static function postLogin() {
    $req = Flight::request();
    $email = trim((string)$req->data->email);
    $password = (string)$req->data->password;
    $errors = ['email' => '', 'password' => ''];
    $error = '';
    $success = '';

    if ($email === '') {
      $errors['email'] = 'Veuillez renseigner votre adresse e-mail.';
    } elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
    }

    if ($password === '') {
      $errors['password'] = 'Veuillez renseigner votre mot de passe.';
    }

    if ($errors['email'] === '' && $errors['password'] === '') {
      $service = new UserService(new UserRepository(Flight::db()));
      $user = $service->authenticate($email, $password);

      if ($user === null) {
        $error = 'Adresse e-mail ou mot de passe incorrect.';
      } else {
        if (session_status() === PHP_SESSION_NONE) {
          session_start();
        }
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        self::$roleLoaded = true;
        self::$currentRole = $user['role'];
        $destination = in_array($user['role'], ['Utilisateur', 'Visiteur'], true)
          ? '/produits'
          : '/accueil';
        Flight::redirect($destination);
        return;
      }
    }

    Flight::render('auth/login', [
      'email' => $email,
      'errors' => $errors,
      'error' => $error,
      'success' => $success
    ]);
  }

  public static function showRegister() {
    if (!self::requirePermission('users.create')) {
      return;
    }

    Flight::render('auth/register', [
      'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
      'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
      'success' => false
    ]);
  }

  public static function validateRegisterAjax() {
    if (!self::requirePermission('users.create', true)) {
      return;
    }

    header('Content-Type: application/json; charset=utf-8');

    try {
      $pdo  = Flight::db();
      $repo = new UserRepository($pdo);

      $req = Flight::request();

      $input = [
        'nom' => $req->data->nom,
        'prenom' => $req->data->prenom,
        'email' => $req->data->email,
        'password' => $req->data->password,
        'confirm_password' => $req->data->confirm_password,
        'telephone' => $req->data->telephone,
      ];

      $res = Validator::validateRegister($input, $repo);

      Flight::json([
        'ok' => $res['ok'],
        'errors' => $res['errors'],
        'values' => $res['values'],
      ]);
    } catch (Throwable $e) {
      http_response_code(500);
      Flight::json([
        'ok' => false,
        'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
        'values' => []
      ]);
    }
  }

  public static function postRegister() {
    if (!self::requirePermission('users.create')) {
      return;
    }

    $pdo  = Flight::db();
    $repo = new UserRepository($pdo);
    $svc  = new UserService($repo);

    $req = Flight::request();

    $input = [
      'nom' => $req->data->nom,
      'prenom' => $req->data->prenom,
      'email' => $req->data->email,
      'password' => $req->data->password,
      'confirm_password' => $req->data->confirm_password,
      'telephone' => $req->data->telephone,
    ];

    $res = Validator::validateRegister($input, $repo);

    if ($res['ok']) {
      $svc->register($res['values'], (string)$input['password']);
      Flight::render('auth/register', [
        'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
        'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
        'success' => true
      ]);
      return;
    }

    Flight::render('auth/register', [
      'values' => $res['values'],
      'errors' => $res['errors'],
      'success' => false
    ]);
  }
}
