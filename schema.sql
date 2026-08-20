

CREATE Table statuts(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE eleves(
    id SERIAL PRIMARY KEY,
    id_responsable int REFERENCES responsables(id),
    ref VARCHAR(50) not NULL,
    prenom VARCHAR(50) not NULL,
    nom VARCHAR(50) not NULL,
    numero VARCHAR(50) not NULL,
    adresse VARCHAR(50) DEFAULT null,
    id_statut int REFERENCES statuts(id)
);

CREATE TABLE responsables(
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(50) not NULL,
    nom VARCHAR(50) not NULL,
    numero VARCHAR(50) not NULL,
    adresse VARCHAR(50) NOT NULL
);



CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(50) not NULL,
    nom VARCHAR(50) not NULL,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(50) NOT NULL,
    role_id int REFERENCES roles(id)
);



CREATE TABLE roles(
    id SERIAL PRIMARY KEY,
    role VARCHAR(50) NOT null
);

CREATE TABLE anneeScolaires(
    id SERIAL PRIMARY KEY,
    annee VARCHAR(50) 
);

CREATE Table etablissements(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT null unique
);

CREATE Table classes(
    id SERIAL PRIMARY KEY,
    id_etablissement int REFERENCES etablissements(id),
    nom VARCHAR(50) NOT null unique
);



CREATE Table inscriptions(
    id SERIAL PRIMARY KEY,
    id_eleve int REFERENCES eleves(id),
    id_annee int REFERENCES anneeScolaires(id),
    id_classe int REFERENCES classes(id),
    id_utilisateur int REFERENCES utilisateurs(id)

);



CREATE TABLE transfert(
    id SERIAL PRIMARY KEY,
    id_etablissement_sortant int REFERENCES etablissements(id),
    id_etablissement_entrant int REFERENCES etablissements(id),
    statut varchar(30) check(statut in ('EN ATTENTE', 'INSCRIT', 'NON AFFECTE'))
);



-- 1. Peuplement des rôles et statuts
INSERT INTO roles (role) VALUES ('Administrateur');
INSERT INTO statuts (nom) VALUES ('Inscrit'), ('Non affecté'), ('En attente');

-- 2. Peuplement des années scolaires et établissements
INSERT INTO anneeScolaires (annee) VALUES ('2026-2027');
INSERT INTO etablissements (nom) VALUES ('Primaire Al Amal');

-- 3. Peuplement des classes
INSERT INTO classes (id_etablissement, nom) VALUES 
((SELECT id FROM etablissements WHERE nom = 'Primaire Al Amal'), 'CM2 A'),
((SELECT id FROM etablissements WHERE nom = 'Primaire Al Amal'), 'CP A'),
((SELECT id FROM etablissements WHERE nom = 'Primaire Al Amal'), 'Non affecté');

-- 4. Peuplement de l'utilisateur (Mariama Faye connectée en haut à droite)
INSERT INTO utilisateurs (prenom, nom, login, password, role_id) VALUES 
('Mariama', 'Faye', 'mfaye', 'password123', (SELECT id FROM roles WHERE role = 'Administrateur'));

-- 5. Peuplement des responsables
INSERT INTO responsables (prenom, nom, numero, adresse) VALUES 
('Marième', 'Fall', '+221 77 420 18 04', 'Dakar'),
('Khadidiatou', 'Sy', '+221 70 456 78 90', 'Dakar'),
('Ibrahima', 'Tidiane', '+221 77 999 88 77', 'Dakar'),
('Babacar', 'Diop', '+221 77 333 22 11', 'Dakar'),
('Saliou', 'Ndiaye', '+221 78 444 33 22', 'Dakar');

-- 6. Peuplement des élèves (avec leurs références, dates de naissance non stockées selon vos tables)
INSERT INTO eleves (id_responsable, ref, prenom, nom, numero, adresse, id_statut) VALUES 
((SELECT id FROM responsables WHERE prenom = 'Marième' AND nom = 'Fall'), 'JE-26001', 'Awa', 'Fall', '+221 77 420 18 04', 'Dakar', (SELECT id FROM statuts WHERE nom = 'Inscrit')),
((SELECT id FROM responsables WHERE prenom = 'Khadidiatou' AND nom = 'Sy'), 'JE-26007', 'Mariama', 'Ba', '+221 70 456 78 90', 'Dakar', (SELECT id FROM statuts WHERE nom = 'Inscrit')),
((SELECT id FROM responsables WHERE prenom = 'Ibrahima' AND nom = 'Tidiane'), 'JE-26008', 'Cheikh', 'Tidiane', '+221 77 999 88 77', 'Dakar', (SELECT id FROM statuts WHERE nom = 'Inscrit')),
((SELECT id FROM responsables WHERE prenom = 'Babacar' AND nom = 'Diop'), 'JE-26011', 'Mouhamed', 'Diop', '+221 77 333 22 11', 'Dakar', (SELECT id FROM statuts WHERE nom = 'Non affecté')),
((SELECT id FROM responsables WHERE prenom = 'Saliou' AND nom = 'Ndiaye'), 'JE-26012', 'Aissatou', 'Ndiaye', '+221 78 444 33 22', 'Dakar', (SELECT id FROM statuts WHERE nom = 'En attente'));

-- 7. Création des inscriptions correspondantes
INSERT INTO inscriptions (id_eleve, id_annee, id_classe, id_utilisateur) VALUES 
((SELECT id FROM eleves WHERE ref = 'JE-26001'), (SELECT id FROM anneeScolaires WHERE annee = '2026-2027'), (SELECT id FROM classes WHERE nom = 'CM2 A'), (SELECT id FROM utilisateurs WHERE login = 'mfaye')),
((SELECT id FROM eleves WHERE ref = 'JE-26007'), (SELECT id FROM anneeScolaires WHERE annee = '2026-2027'), (SELECT id FROM classes WHERE nom = 'CM2 A'), (SELECT id FROM utilisateurs WHERE login = 'mfaye')),
((SELECT id FROM eleves WHERE ref = 'JE-26008'), (SELECT id FROM anneeScolaires WHERE annee = '2026-2027'), (SELECT id FROM classes WHERE nom = 'CP A'), (SELECT id FROM utilisateurs WHERE login = 'mfaye')),
((SELECT id FROM eleves WHERE ref = 'JE-26011'), (SELECT id FROM anneeScolaires WHERE annee = '2026-2027'), (SELECT id FROM classes WHERE nom = 'Non affecté'), (SELECT id FROM utilisateurs WHERE login = 'mfaye')),
((SELECT id FROM eleves WHERE ref = 'JE-26012'), (SELECT id FROM anneeScolaires WHERE annee = '2026-2027'), (SELECT id FROM classes WHERE nom = 'Non affecté'), (SELECT id FROM utilisateurs WHERE login = 'mfaye'));

SELECT 
    i.id AS id,
    e.ref AS ref,
    e.prenom AS prenom,
    e.nom AS nom,
    e.numero AS numero,
    e.adresse AS adresse,
    c.nom AS classe,
    et.nom AS etablissement,
    r.prenom AS prenom_responsable,
    r.nom AS nom_responsable,
    r.numero AS numero_responsable,
    r.adresse AS adresse_responsable,
    s.nom AS statut,
    an.annee AS annee,
    u.prenom AS prenom_utilisateur,
    u.nom AS nom_utilisateur,
    u.login AS login,
    u.password AS password,
    ro.role AS role
FROM inscriptions i
INNER JOIN eleves e ON e.id = i.id_eleve
INNER JOIN classes c ON c.id = i.id_classe
INNER JOIN etablissements et ON et.id = c.id_etablissement
INNER JOIN responsables r ON r.id = e.id_responsable
INNER JOIN statuts s ON s.id = e.id_statut
INNER JOIN anneeScolaires an ON an.id = i.id_annee
INNER JOIN utilisateurs u ON u.id = i.id_utilisateur
INNER JOIN roles ro ON ro.id = u.role_id
WHERE i.id_annee = 1
ORDER BY i.id ASC;



-- nio fatalikou pagination

SELECT 
    i.id AS id,
    e.ref AS ref,
    e.prenom AS prenom,
    e.nom AS nom,
    e.numero AS numero,
    e.adresse AS adresse,
    c.nom AS classe,
    et.nom AS etablissement,
    r.prenom AS prenom_responsable,
    r.nom AS nom_responsable,
    r.numero AS numero_responsable,
    r.adresse AS adresse_responsable,
    s.nom AS statut,
    an.annee AS annee,
    u.prenom AS prenom_utilisateur,
    u.nom AS nom_utilisateur,
    u.login AS login,
    u.password AS password,
    ro.role AS role
FROM inscriptions i
INNER JOIN eleves e ON e.id = i.id_eleve
INNER JOIN classes c ON c.id = i.id_classe
INNER JOIN etablissements et ON et.id = c.id_etablissement
INNER JOIN responsables r ON r.id = e.id_responsable
INNER JOIN statuts s ON s.id = e.id_statut
INNER JOIN anneeScolaires an ON an.id = i.id_annee
INNER JOIN utilisateurs u ON u.id = i.id_utilisateur
INNER JOIN roles ro ON ro.id = u.role_id
WHERE i.id_annee = 1
ORDER BY i.id ASC
;

