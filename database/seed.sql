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
