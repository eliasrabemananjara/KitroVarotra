<?php
class ProfilParametreController
{
    private static function renderProfile(
        array $values,
        array $errors,
        array $passwordErrors,
        bool $success,
        bool $passwordSuccess
    ): void {
        Flight::render('profilParametre/profilParametre', [
            'values' => $values,
            'errors' => $errors,
            'passwordErrors' => $passwordErrors,
            'success' => $success,
            'passwordSuccess' => $passwordSuccess
        ]);
    }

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

        self::renderProfile(
            [
                'nom' => $user['nom'],
                'email' => $user['email']
            ],
            [
                'nom' => '',
                'email' => ''
            ],
            [
                'ancien' => '',
                'nouveau' => '',
                'confirmation' => ''
            ],
            Flight::request()->query->success === '1',
            Flight::request()->query->password_success === '1'
        );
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
            self::renderProfile(
                [
                    'nom' => $nom,
                    'email' => $email
                ],
                $errors,
                [
                    'ancien' => '',
                    'nouveau' => '',
                    'confirmation' => ''
                ],
                false,
                false
            );
            return;
        }

        try {
            $updated = $repository->updateProfile($userId, $nom, $email);
        } catch (PDOException $exception) {
            error_log('Échec de modification du profil : ' . $exception->getMessage());
            self::renderProfile(
                [
                    'nom' => $nom,
                    'email' => $email
                ],
                [
                    'nom' => '',
                    'email' => 'Le profil n’a pas pu être enregistré.'
                ],
                [
                    'ancien' => '',
                    'nouveau' => '',
                    'confirmation' => ''
                ],
                false,
                false
            );
            return;
        }

        if (!$updated) {
            self::renderProfile(
                [
                    'nom' => $nom,
                    'email' => $email
                ],
                [
                    'nom' => '',
                    'email' => 'Votre profil est introuvable.'
                ],
                [
                    'ancien' => '',
                    'nouveau' => '',
                    'confirmation' => ''
                ],
                false,
                false
            );
            return;
        }

        $_SESSION['user']['nom'] = $nom;
        $_SESSION['user']['email'] = $email;
        Flight::redirect('/profil?success=1');
    }

    public static function updatePassword(): void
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
        $ancienMotDePasse = (string) ($request->data->ancien_mot_de_passe ?? '');
        $nouveauMotDePasse = (string) ($request->data->nouveau_mot_de_passe ?? '');
        $confirmation = (string) ($request->data->confirmation_mot_de_passe ?? '');
        $passwordErrors = [
            'ancien' => '',
            'nouveau' => '',
            'confirmation' => ''
        ];

        if ($ancienMotDePasse === '') {
            $passwordErrors['ancien'] = 'Veuillez saisir votre ancien mot de passe.';
        }
        if (strlen($nouveauMotDePasse) < 8) {
            $passwordErrors['nouveau'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        } elseif ($nouveauMotDePasse === $ancienMotDePasse) {
            $passwordErrors['nouveau'] = 'Le nouveau mot de passe doit être différent de l’ancien.';
        }
        if ($confirmation !== $nouveauMotDePasse) {
            $passwordErrors['confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        $repository = new ProfilEtParametreRepository(Flight::db());
        $user = $repository->findById($userId);
        if ($user === null) {
            Flight::redirect('/login');
            return;
        }

        $passwordHash = $repository->findPasswordHashById($userId);
        if (
            $passwordErrors['ancien'] === ''
            && ($passwordHash === null || !password_verify($ancienMotDePasse, $passwordHash))
        ) {
            $passwordErrors['ancien'] = 'L’ancien mot de passe est incorrect.';
        }

        if (
            $passwordErrors['ancien'] !== ''
            || $passwordErrors['nouveau'] !== ''
            || $passwordErrors['confirmation'] !== ''
        ) {
            self::renderProfile(
                [
                    'nom' => $user['nom'],
                    'email' => $user['email']
                ],
                [
                    'nom' => '',
                    'email' => ''
                ],
                $passwordErrors,
                false,
                false
            );
            return;
        }

        $newPasswordHash = password_hash($nouveauMotDePasse, PASSWORD_DEFAULT);
        if ($newPasswordHash === false) {
            throw new RuntimeException('Impossible de sécuriser le nouveau mot de passe.');
        }

        try {
            $updated = $repository->updatePassword($userId, $newPasswordHash);
        } catch (PDOException $exception) {
            error_log('Échec de changement du mot de passe : ' . $exception->getMessage());
            $passwordErrors['nouveau'] = 'Le mot de passe n’a pas pu être enregistré.';
            self::renderProfile(
                [
                    'nom' => $user['nom'],
                    'email' => $user['email']
                ],
                [
                    'nom' => '',
                    'email' => ''
                ],
                $passwordErrors,
                false,
                false
            );
            return;
        }

        if (!$updated) {
            Flight::redirect('/login');
            return;
        }

        Flight::redirect('/profil?password_success=1');
    }
}