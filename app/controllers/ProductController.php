<?php
class ProductController {

  private static function renderProductForm(
    array $values,
    array $errors = [],
    string $formAction = '/ajoutProduit',
    string $formTitle = 'Ajouter un produit',
    string $submitLabel = 'Enregistrer le produit',
    bool $imageRequired = true
  ): void {
    $repository = new ProduitsRepository(Flight::db());
    Flight::render('produits/ajoutProduit', [
      'categories' => $repository->findAllCategories(),
      'values' => $values,
      'errors' => $errors,
      'formAction' => $formAction,
      'formTitle' => $formTitle,
      'submitLabel' => $submitLabel,
      'imageRequired' => $imageRequired
    ]);
  }

  private static function availableProductImages(): array {
    $files = glob(__DIR__ . '/../../public/assets/*');
    $extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $images = [];

    foreach ($files ?: [] as $file) {
      if (
        is_file($file)
        && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $extensions, true)
      ) {
        $images[] = basename($file);
      }
    }

    sort($images, SORT_NATURAL | SORT_FLAG_CASE);

    return $images;
  }

  private static function readProductFormValues(): array {
    $request = Flight::request();

    return [
      'idCategorie' => trim((string) ($request->data->idCategorie ?? '')),
      'nom' => trim((string) ($request->data->nom ?? '')),
      'image' => trim((string) ($request->data->currentImage ?? '')),
      'prix' => trim((string) ($request->data->prix ?? '')),
      'description' => trim((string) ($request->data->description ?? ''))
    ];
  }

  private static function validateProductForm(array $values, array $categories): array {
    $errors = [
      'idCategorie' => '',
      'nom' => '',
      'prix' => ''
    ];
    $categoryId = filter_var($values['idCategorie'], FILTER_VALIDATE_INT);
    $categoryIds = array_map(
      static function (array $category): int {
        return (int) $category['id'];
      },
      $categories
    );

    if ($categoryId === false || !in_array($categoryId, $categoryIds, true)) {
      $errors['idCategorie'] = 'Veuillez choisir une catégorie valide.';
    }

    if ($values['nom'] === '' || mb_strlen($values['nom'], 'UTF-8') > 100) {
      $errors['nom'] = 'Le nom est obligatoire et ne doit pas dépasser 100 caractères.';
    }

    if (
      preg_match('/\A\d+(?:\.\d{1,2})?\z/', $values['prix']) !== 1
      || (float) $values['prix'] <= 0
      || (float) $values['prix'] > 99999999.99
    ) {
      $errors['prix'] = 'Le prix doit être positif, avec au maximum deux décimales.';
    }

    return $errors;
  }

  private static function processProductImage(
    array &$values,
    array &$errors,
    bool $required
  ): bool {
    try {
      $uploadedImage = UploadController::storeProductImage(
        Flight::request()->files->image
      );
    } catch (InvalidArgumentException | RuntimeException $exception) {
      $errors['image'] = $exception->getMessage();
      return false;
    }

    if ($uploadedImage !== null) {
      $values['image'] = $uploadedImage;
    }

    if (!in_array($values['image'], self::availableProductImages(), true)) {
      $errors['image'] = $required
        ? 'Veuillez sélectionner une image pour le produit.'
        : 'Veuillez conserver une image valide ou en téléverser une nouvelle.';
      return false;
    }

    return true;
  }

  private static function renderProductNotFound(): void {
    Flight::response()->status(404);
    Flight::render('produits/DetailsProduit', [
      'produit' => null
    ]);
  }

  private static function queryString($query, string $key): string {
    $value = $query->$key ?? '';

    return is_scalar($value) ? trim((string) $value) : '';
  }

  public static function index() {
    if (!AuthController::requirePermission('home.view')) {
      return;
    }

    Flight::render('accueil');
  }

  public static function showList() {
    $request = Flight::request();
    $repository = new ProduitsRepository(Flight::db());
    $categories = $repository->findAllCategories();
    $categoryId = filter_var(
      self::queryString($request->query, 'category'),
      FILTER_VALIDATE_INT
    );
    $categoryIds = array_map(
      static function (array $category): int {
        return (int) $category['id'];
      },
      $categories
    );
    if ($categoryId === false || !in_array($categoryId, $categoryIds, true)) {
      $categoryId = null;
    }

    $search = mb_substr(self::queryString($request->query, 'search'), 0, 100, 'UTF-8');
    $sort = self::queryString($request->query, 'sort');
    if (!in_array($sort, ['nom', 'categorie', 'prix'], true)) {
      $sort = 'nom';
    }
    $direction = strtolower(self::queryString($request->query, 'direction')) === 'desc'
      ? 'desc'
      : 'asc';

    Flight::render('produits/listeProduits', [
      'produits' => $repository->findAllProducts($search, $categoryId, $sort, $direction),
      'categories' => $categories,
      'search' => $search,
      'categoryId' => $categoryId,
      'sort' => $sort,
      'direction' => $direction,
      'erreur' => self::queryString($request->query, 'erreur'),
      'success' => self::queryString($request->query, 'success')
    ]);
  }

  public static function showFormProduit(): void {
    if (!AuthController::requirePermission('products.create')) {
      return;
    }

    self::renderProductForm([
      'idCategorie' => '',
      'nom' => '',
      'image' => '',
      'prix' => '',
      'description' => ''
    ]);
  }

  public static function storeProduit(): void {
    if (!AuthController::requirePermission('products.create')) {
      return;
    }

    $values = self::readProductFormValues();
    $repository = new ProduitsRepository(Flight::db());
    $categories = $repository->findAllCategories();
    $errors = self::validateProductForm($values, $categories);
    if (count(array_filter($errors)) > 0) {
      self::renderProductForm($values, $errors);
      return;
    }
    if (!self::processProductImage($values, $errors, true)) {
      self::renderProductForm($values, $errors);
      return;
    }

    $categoryId = (int) $values['idCategorie'];
    $productId = $repository->createProduit(
      $categoryId,
      $values['nom'],
      $values['image'],
      (float) $values['prix'],
      $values['description'] === '' ? null : $values['description']
    );

    Flight::redirect('/detailsProduits/' . $productId);
  }

  public static function showEditForm($id): void {
    if (!AuthController::requirePermission('products.update')) {
      return;
    }

    $id = filter_var($id, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
      self::renderProductNotFound();
      return;
    }

    $repository = new ProduitsRepository(Flight::db());
    $produit = $repository->findById($id);
    if ($produit === null) {
      self::renderProductNotFound();
      return;
    }

    self::renderProductForm(
      [
        'idCategorie' => (string) $produit['idCategorie'],
        'nom' => $produit['nom'],
        'image' => $produit['image'],
        'prix' => (string) $produit['prix'],
        'description' => $produit['description'] ?? ''
      ],
      [],
      '/modifierProduit/' . $id,
      'Modifier un produit',
      'Enregistrer les modifications',
      false
    );
  }

  public static function updateProduit($id): void {
    if (!AuthController::requirePermission('products.update')) {
      return;
    }

    $id = filter_var($id, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
      self::renderProductNotFound();
      return;
    }

    $repository = new ProduitsRepository(Flight::db());
    if ($repository->findById($id) === null) {
      self::renderProductNotFound();
      return;
    }

    $values = self::readProductFormValues();
    $categories = $repository->findAllCategories();
    $errors = self::validateProductForm($values, $categories);
    if (count(array_filter($errors)) > 0) {
      self::renderProductForm(
        $values,
        $errors,
        '/modifierProduit/' . $id,
        'Modifier un produit',
        'Enregistrer les modifications'
      );
      return;
    }
    if (!self::processProductImage($values, $errors, false)) {
      self::renderProductForm(
        $values,
        $errors,
        '/modifierProduit/' . $id,
        'Modifier un produit',
        'Enregistrer les modifications',
        false
      );
      return;
    }

    $repository->updateProduit(
      $id,
      (int) $values['idCategorie'],
      $values['nom'],
      $values['image'],
      (float) $values['prix'],
      $values['description'] === '' ? null : $values['description']
    );

    Flight::redirect('/detailsProduits/' . $id);
  }

  public static function deleteProduit($id): void {
    if (!AuthController::requirePermission('products.delete')) {
      return;
    }

    $id = filter_var($id, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
      self::renderProductNotFound();
      return;
    }

    $repository = new ProduitsRepository(Flight::db());
    if ($repository->findById($id) === null) {
      self::renderProductNotFound();
      return;
    }

    if (!$repository->softDeleteProduit($id)) {
      Flight::redirect('/produits?erreur=' . rawurlencode('Ce produit est déjà dans la corbeille.'));
      return;
    }

    Flight::redirect('/produits?success=' . rawurlencode('Produit placé dans la corbeille.'));
  }

  public static function produitDetail($id) {
    $id = filter_var($id, FILTER_VALIDATE_INT);
    $produit = null;

    if ($id !== false && $id > 0) {
      $repository = new ProduitsRepository(Flight::db());
      $produit = $repository->DetailsProduit($id);
    }

    if ($produit === null) {
      self::renderProductNotFound();
      return;
    }

    Flight::render('produits/DetailsProduit', [
      'produit' => $produit
    ]);
  }

  public function commandeProduit(){
    Flight::render('produits/commandesProduits');
  }

}