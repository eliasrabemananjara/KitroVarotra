# KitroVarotra

## Prérequis

- PHP avec les extensions `pdo_sqlite` et `mbstring`
- Les dépendances Composer

## Lancement

Depuis la racine du projet, lancez :

```bash
php -S localhost:8000 -t public
```

Ouvrez ensuite `http://localhost:8000`. Le schéma, les statuts et les données
de démonstration sont initialisés automatiquement. Les bases existantes sont
migrées au démarrage; les anciennes lignes de commande reçoivent le prix actuel
du produit, car leur prix historique n'était pas enregistré.

La page d’accueil affiche la connexion (`/` ou `/login`). Le formulaire
d’inscription est accessible sur `/register`.

Après connexion, `/accueil` donne accès aux rubriques. La liste des produits est
sur `/produits`. Le bouton « Commander » ouvre le formulaire du produit; celui-ci
peut ensuite être ajouté au panier (`/panier`) avant de confirmer la commande
avec le nom et le contact du client. Le prix de chaque produit est conservé dans
la ligne de commande au moment de l'achat.

Les pages principales partagent une barre de navigation. Le bouton « Déconnexion »
ferme la session et ramène à `/login`.

Les commandes sont consultables sur `/listeCommande`. Une commande « En
attente » peut y être validée ou refusée; les commandes déjà traitées ne
proposent plus ces actions.

Les suppressions de produits, commandes et clients les déplacent vers la
corbeille (`/corbeille`); la gestion des clients (liste, ajout, modification)
se trouve sur `/clients`.
Un utilisateur connecté peut restaurer ou supprimer définitivement un élément.
La suppression définitive d'une commande supprime aussi ses lignes; un produit
ou un client encore lié à une commande ne peut pas être supprimé définitivement.

Les rôles et les comptes de démonstration de l’administrateur et du gestionnaire
sont ajoutés automatiquement depuis `database/seed.sql`. Les mots de passe
initiaux sont `Admin123!` et `Gestionnaire123!`. Ces comptes sont réservés au
développement : changez leurs mots de passe avant toute mise en production.
La protection des routes selon les rôles n'est pas encore implémentée; ne
déployez pas l'application en production dans cet état.
