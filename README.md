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

La page de connexion est accessible sur `/` ou `/login`. Un visiteur peut
choisir « Voir en tant que visiteur » pour consulter les produits sans compte.
La création d’un compte employé (`/register`) est réservée à l’administrateur.

Après connexion, `/accueil` donne accès aux rubriques. La liste des produits est
sur `/produits`. Le bouton « Commander » ouvre le formulaire du produit; celui-ci
peut ensuite être ajouté au panier (`/panier`) avant de confirmer la commande
avec le nom et le contact du client. Le prix de chaque produit est conservé dans
la ligne de commande au moment de l'achat.

Les pages principales partagent une barre de navigation. Le bouton « Déconnexion »
ferme la session et ramène à `/login`.
Un utilisateur connecté peut modifier son nom et son adresse e-mail depuis
`/profil`. Il peut également y changer son mot de passe en saisissant l’ancien.

Les images des produits sont enregistrées sous forme de noms de fichiers dans
`public/assets`. Le formulaire propose les images présentes dans ce dossier;
les pages produits construisent leur chemin d’affichage à partir de ces noms.
Lors de l’ajout ou de la modification d’un produit, une image JPEG, PNG ou WebP
peut être téléversée (5 Mo maximum); la modification conserve l’image actuelle
si aucun nouveau fichier n’est choisi.

Les routes et actions existantes sont vérifiées côté serveur selon le rôle
enregistré en base de données. Le visiteur consulte seulement les produits;
l’utilisateur gère les clients et crée des commandes; le gestionnaire gère les
opérations et la corbeille; l’administrateur a toutes les permissions. Un accès
web non autorisé renvoie une erreur 403; une API privée renvoie 401 sans
connexion.

Les permissions sont centralisées dans `AuthController`. Les pages de gestion
des comptes, rôles, permissions et tableaux de bord ne font pas encore partie
de l’application; leurs permissions sont prévues, mais ces fonctionnalités
n’ont pas de routes à protéger.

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
