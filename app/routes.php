<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';

Flight::route('GET /', ['AuthController', 'showLogin']);
Flight::route('GET /login', ['AuthController', 'showLogin']);
Flight::route('POST /login', ['AuthController', 'postLogin']);
Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

$produitRepositoryPath = __DIR__ . '/repositories/ProduitRepository.php';
$produitControllerPath = __DIR__ . '/controllers/ProduitController.php';

if (is_file($produitRepositoryPath) && is_file($produitControllerPath)) {
    require_once $produitRepositoryPath;
    require_once $produitControllerPath;
    require_once __DIR__ . '/repositories/ClientRepository.php';
    require_once __DIR__ . '/repositories/CommandeRepository.php';
    require_once __DIR__ . '/controllers/CommandeController.php';

    Flight::route('GET /accueil', ['ProduitController', 'index']);
    Flight::route('GET /produits', ['ProduitController', 'index']);
    Flight::route('GET /createCommande', ['CommandeController', 'create']);
    Flight::route('POST /panier/ajouter', ['CommandeController', 'addToCart']);
    Flight::route('GET /panier', ['CommandeController', 'showCart']);
    Flight::route('POST /panier/supprimer', ['CommandeController', 'removeFromCart']);
    Flight::route('POST /commande/confirmer', ['CommandeController', 'confirm']);
    Flight::route('GET /listeCommande', ['CommandeController', 'list']);
} else {
    $unavailable = function () {
        Flight::halt(503, 'Le catalogue et les commandes seront disponibles après la synchronisation des composants produits.');
    };

    Flight::route('GET /accueil', $unavailable);
    Flight::route('GET /produits', $unavailable);
    Flight::route('GET /createCommande', $unavailable);
    Flight::route('POST /panier/ajouter', $unavailable);
    Flight::route('GET /panier', $unavailable);
    Flight::route('POST /panier/supprimer', $unavailable);
    Flight::route('POST /commande/confirmer', $unavailable);
    Flight::route('GET /listeCommande', $unavailable);
}
