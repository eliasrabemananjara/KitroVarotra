<?php
class ClientController
{
    private static function readFormValues(): array
    {
        $request = Flight::request();
        $nom = $request->data->nom ?? '';
        $contact = $request->data->contact ?? '';

        return [
            'nom' => is_scalar($nom) ? trim((string) $nom) : '',
            'contact' => is_scalar($contact) ? trim((string) $contact) : ''
        ];
    }

    private static function validateForm(array $values): array
    {
        $errors = ['nom' => '', 'contact' => ''];

        if (mb_strlen($values['nom'], 'UTF-8') < 2 || mb_strlen($values['nom'], 'UTF-8') > 100) {
            $errors['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }
        if ($values['contact'] === '' || mb_strlen($values['contact'], 'UTF-8') > 100) {
            $errors['contact'] = 'Le contact est obligatoire et ne doit pas dépasser 100 caractères.';
        }

        return $errors;
    }

    private static function renderForm(
        array $values,
        array $errors,
        string $action,
        string $title,
        string $submitLabel
    ): void {
        Flight::render('clients/formulaire', [
            'values' => $values,
            'errors' => $errors,
            'formAction' => $action,
            'formTitle' => $title,
            'submitLabel' => $submitLabel
        ]);
    }

    public static function list(): void
    {
        if (!AuthController::requirePermission('clients.view')) {
            return;
        }

        $request = Flight::request();
        $success = $request->query->success ?? '';
        $error = $request->query->erreur ?? '';

        Flight::render('clients/listeClients', [
            'clients' => (new ClientRepository(Flight::db()))->findAllActive(),
            'success' => is_scalar($success) ? (string) $success : '',
            'erreur' => is_scalar($error) ? (string) $error : ''
        ]);
    }

    public static function create(): void
    {
        if (!AuthController::requirePermission('clients.create')) {
            return;
        }

        self::renderForm(
            ['nom' => '', 'contact' => ''],
            ['nom' => '', 'contact' => ''],
            '/clients/ajouter',
            'Ajouter un client',
            'Créer le client'
        );
    }

    public static function store(): void
    {
        if (!AuthController::requirePermission('clients.create')) {
            return;
        }

        $values = self::readFormValues();
        $errors = self::validateForm($values);
        if (count(array_filter($errors)) > 0) {
            self::renderForm($values, $errors, '/clients/ajouter', 'Ajouter un client', 'Créer le client');
            return;
        }

        (new ClientRepository(Flight::db()))->create($values['nom'], $values['contact']);
        Flight::redirect('/clients?success=' . rawurlencode('Client créé.'));
    }

    public static function edit($id): void
    {
        if (!AuthController::requirePermission('clients.update')) {
            return;
        }

        $clientId = filter_var((string) $id, FILTER_VALIDATE_INT);
        if ($clientId === false || $clientId < 1) {
            Flight::redirect('/clients?erreur=' . rawurlencode('Client introuvable.'));
            return;
        }

        $client = (new ClientRepository(Flight::db()))->findActiveById($clientId);
        if ($client === null) {
            Flight::redirect('/clients?erreur=' . rawurlencode('Client introuvable.'));
            return;
        }

        self::renderForm(
            ['nom' => $client['nom'], 'contact' => $client['contact']],
            ['nom' => '', 'contact' => ''],
            '/clients/' . $clientId . '/modifier',
            'Modifier un client',
            'Enregistrer les modifications'
        );
    }

    public static function update($id): void
    {
        if (!AuthController::requirePermission('clients.update')) {
            return;
        }

        $clientId = filter_var((string) $id, FILTER_VALIDATE_INT);
        if ($clientId === false || $clientId < 1) {
            Flight::redirect('/clients?erreur=' . rawurlencode('Client introuvable.'));
            return;
        }

        $repository = new ClientRepository(Flight::db());
        if ($repository->findActiveById($clientId) === null) {
            Flight::redirect('/clients?erreur=' . rawurlencode('Client introuvable.'));
            return;
        }

        $values = self::readFormValues();
        $errors = self::validateForm($values);
        if (count(array_filter($errors)) > 0) {
            self::renderForm(
                $values,
                $errors,
                '/clients/' . $clientId . '/modifier',
                'Modifier un client',
                'Enregistrer les modifications'
            );
            return;
        }

        if (!$repository->update($clientId, $values['nom'], $values['contact'])) {
            Flight::redirect('/clients?erreur=' . rawurlencode('La modification du client a échoué.'));
            return;
        }

        Flight::redirect('/clients?success=' . rawurlencode('Client modifié.'));
    }

    public static function delete($id): void
    {
        if (!AuthController::requirePermission('clients.delete')) {
            return;
        }

        $clientId = filter_var((string) $id, FILTER_VALIDATE_INT);
        if ($clientId === false || $clientId < 1) {
            Flight::redirect('/clients?erreur=' . rawurlencode('Client introuvable.'));
            return;
        }

        if (!(new ClientRepository(Flight::db()))->softDelete($clientId)) {
            Flight::redirect('/clients?erreur=' . rawurlencode(
                'Ce client est introuvable ou déjà dans la corbeille.'
            ));
            return;
        }

        Flight::redirect('/clients?success=' . rawurlencode('Client placé dans la corbeille.'));
    }
}
