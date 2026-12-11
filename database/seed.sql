INSERT INTO role (roleType)
SELECT 'Visiteur'
WHERE NOT EXISTS (SELECT 1 FROM role WHERE roleType = 'Visiteur');

INSERT INTO role (roleType)
SELECT 'Administrateur'
WHERE NOT EXISTS (SELECT 1 FROM role WHERE roleType = 'Administrateur');

INSERT INTO role (roleType)
SELECT 'Utilisateur'
WHERE NOT EXISTS (SELECT 1 FROM role WHERE roleType = 'Utilisateur');

INSERT INTO role (roleType)
SELECT 'Gestionnaire'
WHERE NOT EXISTS (SELECT 1 FROM role WHERE roleType = 'Gestionnaire');

INSERT INTO statutCommande (code, libelle)
SELECT 'en_attente', 'En attente'
WHERE NOT EXISTS (SELECT 1 FROM statutCommande WHERE code = 'en_attente');

INSERT INTO statutCommande (code, libelle)
SELECT 'validee', 'Validée'
WHERE NOT EXISTS (SELECT 1 FROM statutCommande WHERE code = 'validee');

INSERT INTO statutCommande (code, libelle)
SELECT 'refusee', 'Refusée'
WHERE NOT EXISTS (SELECT 1 FROM statutCommande WHERE code = 'refusee');

INSERT OR IGNORE INTO user (username, email, password, nom, prenom, telephone, idRole)
SELECT
    'Administrateur',
    'admin@kitrovarotra.local',
    '$2y$10$Dut4iyy8QWBnpXIxe/IH4.Va7DSRH5WHYEuOGYfe5c9g1kQz9aFxS',
    'Admin',
    'Principal',
    '0000000000',
    (SELECT id FROM role WHERE roleType = 'Administrateur' ORDER BY id LIMIT 1)
WHERE NOT EXISTS (
    SELECT 1 FROM user WHERE email = 'admin@kitrovarotra.local'
);

INSERT OR IGNORE INTO user (username, email, password, nom, prenom, telephone, idRole)
SELECT
    'Gestionnaire',
    'gestionnaire@kitrovarotra.local',
    '$2y$10$CHfjbXjCwaTf53nB5EBScei4GsRwanxz0r/JdFYTRyNwaqbIJqvFG',
    'Gestionnaire',
    'Principal',
    '0000000001',
    (SELECT id FROM role WHERE roleType = 'Gestionnaire' ORDER BY id LIMIT 1)
WHERE NOT EXISTS (
    SELECT 1 FROM user WHERE email = 'gestionnaire@kitrovarotra.local'
);

INSERT INTO categorie (libelle)
SELECT 'Homme'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE libelle = 'Homme');

INSERT INTO categorie (libelle)
SELECT 'Femme'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE libelle = 'Femme');

INSERT INTO categorie (libelle)
SELECT 'Enfant'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE libelle = 'Enfant');

INSERT INTO categorie (libelle)
SELECT 'Sport'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE libelle = 'Sport');

WITH produits_demo (categorie, nom, image, prix, description) AS (
    VALUES
        ('Homme', 'Derby classique', 'Gemini_Generated_Image_9ikrn79ikrn79ikr (1).jpeg', 180000, 'Chaussure habillee en cuir, ideale pour le bureau et les grandes occasions.'),
        ('Homme', 'Mocassin cuir', 'Mocassin cuir.jpeg', 165000, 'Mocassin confortable en cuir souple pour un style elegant au quotidien.'),
        ('Homme', 'Basket urbaine', 'Basket urbaine.jpeg', 135000, 'Basket legere et polyvalente, adaptee aux sorties en ville.'),
        ('Femme', 'Escarpin elegance', 'Gemini_Generated_Image_npn4hqnpn4hqnpn4 (2).jpeg', 155000, 'Escarpin chic avec talon stable, parfait pour les ceremonies et le travail.'),
        ('Femme', 'Sandale ete', 'Gemini_Generated_Image_npn4hqnpn4hqnpn4 (3).jpeg', 95000, 'Sandale ouverte et confortable pour les journees ensoleillees.'),
        ('Femme', 'Ballerine confort', 'Gemini_Generated_Image_npn4hqnpn4hqnpn4 (1).jpeg', 110000, 'Ballerine souple et legere pour un usage quotidien.'),
        ('Enfant', 'Basket enfant', 'Chaussure scolaire.jpeg', 85000, 'Basket resistante et facile a enfiler, adaptee aux activites des enfants.'),
        ('Enfant', 'Sandale enfant', 'Sandale enfant.jpeg', 60000, 'Sandale pratique avec maintien confortable pour les petits pieds.'),
        ('Enfant', 'Chaussure scolaire', 'Chaussure scolaire.jpeg', 75000, 'Chaussure noire solide et confortable pour aller a l''ecole.'),
        ('Sport', 'Running active', 'Basket urbaine.jpeg', 190000, 'Chaussure de course legere avec semelle amortissante.'),
        ('Sport', 'Basket entrainement', 'Gemini_Generated_Image_npn4hqnpn4hqnpn4 (1).jpeg', 175000, 'Basket stable et respirante pour les entrainements en salle.'),
        ('Sport', 'Chaussure de randonnee', 'Basket urbaine.jpeg', 220000, 'Chaussure robuste avec semelle adherente pour les chemins de randonnee.')
)
INSERT INTO produit (idCategorie, nom, image, prix, description)
SELECT c.id, p.nom, p.image, p.prix, p.description
FROM produits_demo AS p
JOIN categorie AS c ON c.libelle = p.categorie
WHERE NOT EXISTS (
    SELECT 1 FROM produit WHERE nom = p.nom
);
