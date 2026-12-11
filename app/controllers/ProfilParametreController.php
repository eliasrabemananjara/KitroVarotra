<?php
class ProfilParametreController
{
    private static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private static function currentUserId(): ?int
    {
        self::startSession();
        $userId = filter_var($_SESSION['user']['id'] ?? null, FILTER_VALIDATE_INT);

        return $userId !== false && $userId > 0 ? $userId : null;
    }

    public static function edit(): void
    {
        if (!AuthController::isAuthenticated()) {
            Flight::redirect('/login');
            return;
        }

        $userId = self::currentUserId();
        if ($userId === null) {
            Flight::redirect('/login');
            return;
        }

        $repository = new ProfilEtParametreRepository(Flight::db());
        $user = $repository->findById($userId);
        if ($user === null) {
            Flight::redirect('/login');
            return;
        }

        Flight::render('profilParametre/profilParametre', [
            'values' => [
                'nom' => $user['nom'],
                'email' => $user['email']
            ],
            'errors' => [
                'nom' => '',
                'email' => ''
            ],
            'success' => Flight::request()->query->success === '1'
        ]);
    }

    public static function update(): void
    {
        if (!AuthController::isAuthenticated()) {
            Flight::redirect('/login');
            return;
        }

        $userId = self::currentUserId();
        if ($userId === null) {
            Flight::redirect('/login');
            return;
        }

        $request = Flight::request();
        $nom = trim((string) ($request->data->nom ?? ''));
        $email = trim((string) ($request->data->email ?? ''));
        $errors = [
            'nom' => '',
            'email' => ''
        ];

        if (mb_strlen($nom) < 2 || mb_strlen($nom) > 100) {
            $errors['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }
        if ($email === '') {
            $errors['email'] = 'L’e-mail est obligatoire.';
        } elseif (mb_strlen($email) > 100) {
            $errors['email'] = 'L’e-mail ne doit pas dépasser 100 caractères.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
        }

        $repository = new ProfilEtParametreRepository(Flight::db());
        if (
            $errors['email'] === ''
            && $repository->emailExistsForAnotherUser($email, $userId)
        ) {
            $errors['email'] = 'Cet e-mail est déjà utilisé.';
        }

        if ($errors['nom'] !== '' || $errors['email'] !== '') {
            Flight::render('profilParametre/profilParametre', [
                'values' => [
                    'nom' => $nom,
                    'email' => $email
                ],
                'errors' => $errors,
                'success' => false
            ]);
            return;
        }

        try {
            $updated = $repository->updateProfile($userId, $nom, $email);
        } catch (PDOException $exception) {
            error_log('Échec de modification du profil : ' . $exception->getMessage());
            Flight::render('profilParametre/profilParametre', [
                'values' => [
                    'nom' => $nom,
                    'email' => $email
                ],
                'errors' => [
                    'nom' => '',
                    'email' => 'Le profil n’a pas pu être enregistré.'
                ],
                'success' => false
            ]);
            return;
        }

        if (!$updated) {
            Flight::render('profilParametre/profilParametre', [
                'values' => [
                    'nom' => $nom,
                    'email' => $email
                ],
                'errors' => [
                    'nom' => '',
                    'email' => 'Votre profil est introuvable.'
                ],
                'success' => false
            ]);
            return;
        }

        $_SESSION['user']['nom'] = $nom;
        $_SESSION['user']['email'] = $email;
        Flight::redirect('/profil?success=1');
    }
}