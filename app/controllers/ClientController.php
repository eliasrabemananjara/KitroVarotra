<?php
class ClientController
{
    public static function list(): void
    {
        if (!AuthController::requireLogin()) {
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

    public static function delete($id): void
    {
        if (!AuthController::requireLogin()) {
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
