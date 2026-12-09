<?php
class CommandeController
{
    private static function queryString($query, string $key): string
    {
        $value = $query->$key ?? '';

        return is_scalar($value) ? trim((string) $value) : '';
    }

    private static function validDate(string $value): string
    {
        if (preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $matches) !== 1) {
            return '';
        }

        return checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1])
            ? $value
            : '';
    }

    private static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private static function readCart(): array
    {
        $cart = $_SESSION['panier'] ?? [];
        if (!is_array($cart)) {
            throw new RuntimeException('Le panier de la session est invalide.');
        }

        $normalizedCart = [];
        foreach ($cart as $productId => $quantity) {
            $id = filter_var((string) $productId, FILTER_VALIDATE_INT);
            $amount = filter_var((string) $quantity, FILTER_VALIDATE_INT);
            if ($id === false || $id < 1 || $amount === false || $amount < 1) {
                throw new RuntimeException('Le panier contient une ligne invalide.');
            }

            $normalizedCart[$id] = $amount;
        }

        return $normalizedCart;
    }

    private static function renderCart(
        array $cart,
        string $error = '',
        string $nom = '',
        string $contact = '',
        array $fieldErrors = []
    ): void {
        $repository = new ProduitsRepository(Flight::db());
        $products = $repository->findByIds(array_keys($cart));
        $items = [];
        $total = 0;
        $canConfirm = $cart !== [];

        foreach ($cart as $productId => $quantity) {
            if (!isset($products[$productId])) {
                $items[] = [
                    'id' => $productId,
                    'nom' => 'Produit indisponible',
                    'prix' => 0,
                    'quantite' => $quantity,
                    'sousTotal' => 0,
                    'disponible' => false
                ];
                $canConfirm = false;
                continue;
            }

            $product = $products[$productId];
            $subtotal = (float) $product['prix'] * $quantity;
            $items[] = [
                'id' => (int) $product['id'],
                'nom' => $product['nom'],
                'prix' => (float) $product['prix'],
                'quantite' => $quantity,
                'sousTotal' => $subtotal,
                'disponible' => true
            ];
            $total += $subtotal;
        }

        Flight::render('commande/panier', [
            'items' => $items,
            'total' => $total,
            'canConfirm' => $canConfirm,
            'error' => $error,
            'fieldErrors' => $fieldErrors,
            'nom' => $nom,
            'contact' => $contact
        ]);
    }

    public static function create(): void
    {
        if (!AuthController::requirePermission('orders.create')) {
            return;
        }

        $request = Flight::request();
        $productId = filter_var(
            (string) ($request->query->idProduit ?? ''),
            FILTER_VALIDATE_INT
        );

        if ($productId === false || $productId < 1) {
            Flight::redirect('/produits?erreur=' . rawurlencode('Produit introuvable.'));
            return;
        }

        $product = (new ProduitsRepository(Flight::db()))->findById($productId);
        if ($product === null) {
            Flight::redirect('/produits?erreur=' . rawurlencode('Produit introuvable.'));
            return;
        }

        Flight::render('commande/createCommande', [
            'produit' => $product,
            'erreurQuantite' => '',
            'quantite' => '1'
        ]);
    }

    public static function addToCart(): void
    {
        if (!AuthController::requirePermission('orders.create')) {
            return;
        }

        $request = Flight::request();
        $productId = filter_var(
            (string) ($request->data->idProduit ?? ''),
            FILTER_VALIDATE_INT
        );
        if ($productId === false || $productId < 1) {
            Flight::redirect('/produits?erreur=' . rawurlencode('Produit introuvable.'));
            return;
        }

        $repository = new ProduitsRepository(Flight::db());
        $product = $repository->findById($productId);
        if ($product === null) {
            Flight::redirect('/produits?erreur=' . rawurlencode('Produit introuvable.'));
            return;
        }

        $quantityInput = $request->data->quantite ?? '';
        $quantityValue = is_scalar($quantityInput) ? trim((string) $quantityInput) : '';
        $quantity = filter_var($quantityValue, FILTER_VALIDATE_INT);
        if ($quantity === false || $quantity < 1) {
            Flight::render('commande/createCommande', [
                'produit' => $product,
                'erreurQuantite' => 'La quantité doit être un nombre entier supérieur à zéro.',
                'quantite' => $quantityValue
            ]);
            return;
        }

        self::startSession();
        $cart = self::readCart();
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        $_SESSION['panier'] = $cart;

        Flight::redirect('/panier');
    }

    public static function showCart(): void
    {
        if (!AuthController::requirePermission('orders.create')) {
            return;
        }

        self::startSession();
        $request = Flight::request();
        $error = self::queryString($request->query, 'erreur');
        self::renderCart(self::readCart(), $error);
    }

    public static function removeFromCart(): void
    {
        if (!AuthController::requirePermission('orders.create')) {
            return;
        }

        self::startSession();
        $request = Flight::request();
        $productIdInput = $request->data->idProduit ?? '';
        $productId = is_scalar($productIdInput)
            ? filter_var((string) $productIdInput, FILTER_VALIDATE_INT)
            : false;

        if ($productId === false || $productId < 1) {
            Flight::redirect('/panier?erreur=' . rawurlencode('Article introuvable dans le panier.'));
            return;
        }

        $cart = self::readCart();
        if (!array_key_exists($productId, $cart)) {
            Flight::redirect('/panier?erreur=' . rawurlencode('Cet article ne figure pas dans le panier.'));
            return;
        }

        unset($cart[$productId]);
        $_SESSION['panier'] = $cart;
        Flight::redirect('/panier');
    }

    public static function confirm(): void
    {
        if (!AuthController::requirePermission('orders.create')) {
            return;
        }

        self::startSession();
        $cart = self::readCart();
        $request = Flight::request();
        $nom = trim((string) ($request->data->nom ?? ''));
        $contact = trim((string) ($request->data->contact ?? ''));

        if ($cart === []) {
            self::renderCart($cart, 'Le panier est vide.', $nom, $contact);
            return;
        }
        $fieldErrors = ['nom' => '', 'contact' => ''];
        if (mb_strlen($nom) < 2 || mb_strlen($nom) > 100) {
            $fieldErrors['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }
        if ($contact === '' || mb_strlen($contact) > 100) {
            $fieldErrors['contact'] = 'Le contact est obligatoire et ne doit pas dépasser 100 caractères.';
        }
        if (count(array_filter($fieldErrors)) > 0) {
            self::renderCart($cart, '', $nom, $contact, $fieldErrors);
            return;
        }

        $pdo = Flight::db();
        $productRepository = new ProduitsRepository($pdo);
        $availableProducts = $productRepository->findByIds(array_keys($cart));
        foreach ($cart as $productId => $quantity) {
            if (!isset($availableProducts[$productId])) {
                self::renderCart(
                    $cart,
                    'Un produit du panier n’est plus disponible. Supprimez-le avant de confirmer.',
                    $nom,
                    $contact
                );
                return;
            }
        }

        try {
            $commandeId = (new CommandeRepository(
                $pdo,
                new ClientRepository($pdo)
            ))->createFromCart($nom, $contact, $cart);
        } catch (DomainException $exception) {
            self::renderCart(
                $cart,
                'Un produit du panier n’est plus disponible. Supprimez-le avant de confirmer.',
                $nom,
                $contact
            );
            return;
        } catch (PDOException $exception) {
            error_log('Échec de création de commande : ' . $exception->getMessage());
            self::renderCart(
                $cart,
                'La commande n’a pas pu être enregistrée. Le panier a été conservé.',
                $nom,
                $contact
            );
            return;
        }

        unset($_SESSION['panier']);
        Flight::redirect('/listeCommande?created=' . $commandeId);
    }

    public static function updateStatus($id): void
    {
        if (!AuthController::requirePermission('orders.status')) {
            return;
        }

        $orderId = filter_var((string) $id, FILTER_VALIDATE_INT);
        if ($orderId === false || $orderId < 1) {
            Flight::redirect('/listeCommande?erreur=' . rawurlencode('Commande introuvable.'));
            return;
        }

        $request = Flight::request();
        $statusCode = self::queryString($request->data, 'status');
        if (!in_array($statusCode, ['validee', 'refusee'], true)) {
            Flight::redirect('/listeCommande?erreur=' . rawurlencode('Statut demandé invalide.'));
            return;
        }

        $pdo = Flight::db();
        $repository = new CommandeRepository($pdo, new ClientRepository($pdo));
        if (!$repository->updatePendingStatus($orderId, $statusCode)) {
            Flight::redirect('/listeCommande?erreur=' . rawurlencode(
                'Cette commande est introuvable ou a déjà été traitée.'
            ));
            return;
        }

        Flight::redirect('/listeCommande?updated=' . $orderId . '&status=' . rawurlencode($statusCode));
    }

    public static function delete($id): void
    {
        if (!AuthController::requirePermission('orders.delete')) {
            return;
        }

        $orderId = filter_var((string) $id, FILTER_VALIDATE_INT);
        if ($orderId === false || $orderId < 1) {
            Flight::redirect('/listeCommande?erreur=' . rawurlencode('Commande introuvable.'));
            return;
        }

        $pdo = Flight::db();
        $repository = new CommandeRepository($pdo, new ClientRepository($pdo));
        if (!$repository->softDelete($orderId)) {
            Flight::redirect('/listeCommande?erreur=' . rawurlencode(
                'Cette commande est introuvable ou déjà dans la corbeille.'
            ));
            return;
        }

        Flight::redirect('/listeCommande?success=' . rawurlencode('Commande placée dans la corbeille.'));
    }

    public static function list(): void
    {
        if (!AuthController::requirePermission('orders.view')) {
            return;
        }

        $request = Flight::request();
        $pdo = Flight::db();
        $repository = new CommandeRepository($pdo, new ClientRepository($pdo));
        $createdId = filter_var(
            self::queryString($request->query, 'created'),
            FILTER_VALIDATE_INT
        );
        $success = $createdId !== false && $createdId > 0
            ? 'La commande #' . $createdId . ' a été créée avec le statut « En attente ».'
            : '';
        $updatedId = filter_var(
            self::queryString($request->query, 'updated'),
            FILTER_VALIDATE_INT
        );
        $updatedCode = self::queryString($request->query, 'status');
        $updatedLabel = [
            'validee' => 'validée',
            'refusee' => 'refusée'
        ][$updatedCode] ?? '';
        if ($success === '' && $updatedId !== false && $updatedId > 0 && $updatedLabel !== '') {
            $success = 'La commande #' . $updatedId . ' a été ' . $updatedLabel . '.';
        }
        $search = mb_substr(self::queryString($request->query, 'search'), 0, 100, 'UTF-8');
        $status = mb_substr(self::queryString($request->query, 'status'), 0, 50, 'UTF-8');
        $dateFrom = self::validDate(self::queryString($request->query, 'date_from'));
        $dateTo = self::validDate(self::queryString($request->query, 'date_to'));
        $sort = self::queryString($request->query, 'sort');
        if (!in_array(
            $sort,
            ['id', 'dateCommande', 'nomClient', 'contactClient', 'statut', 'nombreProduits', 'total'],
            true
        )) {
            $sort = 'dateCommande';
        }
        $direction = strtolower(self::queryString($request->query, 'direction')) === 'asc'
            ? 'asc'
            : 'desc';

        Flight::render('commande/listeCommande', [
            'commandes' => $repository->findAll(
                $search,
                $status,
                $dateFrom,
                $dateTo,
                $sort,
                $direction
            ),
            'statuses' => $repository->findStatuses(),
            'search' => $search,
            'status' => $status,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'sort' => $sort,
            'direction' => $direction,
            'success' => $success,
            'erreur' => self::queryString($request->query, 'erreur')
        ]);
    }
}
