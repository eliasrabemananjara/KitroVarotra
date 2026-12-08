<?php
class ProductController {
  public static function showList() {
    $repository = new ProduitsRepository(Flight::db());
    $produits = $repository->findAllProducts();

    Flight::render('produits/listeProduits', [
      'produits' => $produits
    ]);
  }

  public static function produitDetail($id) {
    $id = filter_var($id, FILTER_VALIDATE_INT);
    $produit = null;

    if ($id !== false && $id > 0) {
      $repository = new ProduitsRepository(Flight::db());
      $produit = $repository->DetailsProduit($id);
    }

    if ($produit === null) {
      Flight::response()->status(404);
      Flight::render('produits/DetailsProduit', [
        'produit' => null
      ]);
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
