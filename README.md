# KitroVarotra

## Prérequis

- PHP avec les extensions `pdo_sqlite` et `mbstring`
- Les dépendances Composer

## Lancement

Depuis la racine du projet, lancez :

```bash
php -S localhost:8000 -t public
```

Ouvrez ensuite `http://localhost:8000`. La base SQLite
`database/fivarotanaKiraro.db` et les tables nécessaires sont initialisées
automatiquement au premier lancement.

La page d’accueil affiche la connexion (`/` ou `/login`). Le formulaire
d’inscription est accessible sur `/register`.

Après connexion, `/accueil` affiche les produits disponibles. Le bouton
« Commander » permet d’ajouter des produits au panier (`/panier`) avant de
confirmer la commande avec le nom et le contact du client. Les commandes
enregistrées sont consultables sur `/listeCommande`. Ces routes sont activées
lorsque les classes `ProduitController` et `ProduitRepository` sont présentes;
elles répondent temporairement avec le statut HTTP 503 en attendant leur
synchronisation.

Les rôles et les comptes de démonstration de l’administrateur et du gestionnaire
sont ajoutés automatiquement depuis `database/seed.sql`. Les mots de passe
initiaux sont `Admin123!` et `Gestionnaire123!`. Ces comptes sont réservés au
développement : changez leurs mots de passe avant toute mise en production.
