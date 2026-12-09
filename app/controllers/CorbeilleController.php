<?php
class CorbeilleController
{
    private static function redirectError(string $message): void
    {
        Flight::redirect('/corbeille?erreur=' . rawurlencode($message));
    }

    private static function label(string $type): string
    {
        return [
            'produits' => 'Produit',
            'commandes' => 'Commande',
            'clients' => 'Client'
        ][$type];
    }

    public static function index(): void
    {
        if (!AuthController::requirePermission('trash.view')) {
            return;
        }

        $pdo = Flight::db();
        $request = Flight::request();
        $success = $request->query->success ?? '';
        $error = $request->query->erreur ?? '';

        Flight::render('corbeille/index', [
            'produits' => (new ProduitsRepository($pdo))->findDeletedProducts(),
            'commandes' => (new CommandeRepository(
                $pdo,
                new ClientRepository($pdo)
            ))->findDeleted(),
            'clients' => (new ClientRepository($pdo))->findDeleted(),
            'success' => is_scalar($success) ? (string) $success : '',
            'erreur' => is_scalar($error) ? (string) $error : ''
        ]);
    }

    public static function restore($type, $id): void
    {
        if (!AuthController::requirePermission('trash.restore')) {
            return;
        }
        if (!is_string($type) || !in_array($type, ['produits', 'commandes', 'clients'], true)) {
            self::redirectError('Type d’élément invalide.');
            return;
        }

        $recordId = filter_var((string) $id, FILTER_VALIDATE_INT);
        if ($recordId === false || $recordId < 1) {
            self::redirectError('Élément introuvable.');
            return;
        }

        $pdo = Flight::db();
        if ($type === 'produits') {
            $restored = (new ProduitsRepository($pdo))->restoreProduit($recordId);
        } elseif ($type === 'commandes') {
            $restored = (new CommandeRepository(
                $pdo,
                new ClientRepository($pdo)
            ))->restore($recordId);
        } else {
            $restored = (new ClientRepository($pdo))->restore($recordId);
        }

        if (!$restored) {
            self::redirectError('Cet élément est introuvable ou n’est plus dans la corbeille.');
            return;
        }

        Flight::redirect('/corbeille?success=' . rawurlencode(self::label($type) . ' restauré.'));
    }

    public static function permanentlyDelete($type, $id): void
    {
        if (!AuthController::requirePermission('trash.delete')) {
            return;
        }
        if (!is_string($type) || !in_array($type, ['produits', 'commandes', 'clients'], true)) {
            self::redirectError('Type d’élément invalide.');
            return;
        }

        $recordId = filter_var((string) $id, FILTER_VALIDATE_INT);
        if ($recordId === false || $recordId < 1) {
            self::redirectError('Élément introuvable.');
            return;
        }

        $pdo = Flight::db();
        if ($type === 'produits') {
            $repository = new ProduitsRepository($pdo);
            $deleted = $repository->permanentlyDeleteProduit($recordId);
            if (!$deleted && $repository->hasOrderLines($recordId)) {
                self::redirectError(
                    'Suppression impossible : ce produit est lié à des commandes. Supprimez-les définitivement d’abord.'
                );
                return;
            }
        } elseif ($type === 'commandes') {
            $deleted = (new CommandeRepository(
                $pdo,
                new ClientRepository($pdo)
            ))->permanentlyDelete($recordId);
        } else {
            $repository = new ClientRepository($pdo);
            $deleted = $repository->permanentlyDelete($recordId);
            if (!$deleted && $repository->hasOrders($recordId)) {
                self::redirectError(
                    'Suppression impossible : ce client est lié à des commandes. Supprimez-les définitivement d’abord.'
                );
                return;
            }
        }

        if (!$deleted) {
            self::redirectError('Cet élément est introuvable ou n’est plus dans la corbeille.');
            return;
        }

        Flight::redirect('/corbeille?success=' . rawurlencode(self::label($type) . ' supprimé définitivement.'));
    }
}
