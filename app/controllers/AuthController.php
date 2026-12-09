<?php
class AuthController {

  public static function requireLogin(): bool {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }

    if (
      !isset($_SESSION['user'])
      || !is_array($_SESSION['user'])
      || empty($_SESSION['user']['id'])
    ) {
      Flight::redirect('/login');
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
        Flight::redirect('/accueil');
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
    Flight::render('auth/register', [
      'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
      'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
      'success' => false
    ]);
  }

  public static function validateRegisterAjax() {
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
