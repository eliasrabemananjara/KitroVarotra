<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/ProduitsRepository.php';
require_once __DIR__ . '/repositories/UserRepository.php';

Flight::route('GET /', ['AuthController', 'showLogin']);
Flight::route('GET /login', ['AuthController', 'showLogin']);
Flight::route('POST /login', ['AuthController', 'postLogin']);
Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);
require_once __DIR__ . '/repositories/ClientRepository.php';
require_once __DIR__ . '/repositories/CommandeRepository.php';
require_once __DIR__ . '/controllers/CommandeController.php';

Flight::route('GET /accueil', ['ProductController', 'index']);
Flight::route('GET /produits', ['ProductController', 'showList']);
Flight::route('GET /detailsProduits/@id', ['ProductController', 'produitDetail']);
Flight::route('GET /modifierProduit/@id', ['ProductController', 'showEditForm']);
Flight::route('POST /modifierProduit/@id', ['ProductController', 'updateProduit']);
Flight::route('POST /supprimerProduit/@id', ['ProductController', 'deleteProduit']);
Flight::route('GET /commandeProduits', ['CommandeController', 'create']);
Flight::route('GET /createCommande', ['CommandeController', 'create']);
Flight::route('POST /ajoutProduit', ['ProductController', 'storeProduit']);
Flight::route('POST /panier/ajouter', ['CommandeController', 'addToCart']);
Flight::route('GET /panier', ['CommandeController', 'showCart']);
Flight::route('POST /panier/supprimer', ['CommandeController', 'removeFromCart']);
Flight::route('POST /commande/confirmer', ['CommandeController', 'confirm']);
Flight::route('POST /commande/@id/statut', ['CommandeController', 'updateStatus']);
Flight::route('GET /listeCommande', ['CommandeController', 'list']);
Flight::route('GET /ajoutProduit', ['ProductController', 'showFormProduit']);
