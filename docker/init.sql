CREATE DATABASE IF NOT EXISTS mabagnole;
USE mabagnole;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    role ENUM('user','admin') NOT NULL DEFAULT 'user'
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE vehicules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modele VARCHAR(100) NOT NULL,
    immatriculation VARCHAR(50) UNIQUE NOT NULL,
    prix_jour DECIMAL(10,2) NOT NULL,
    id_categorie INT NOT NULL,
    disponible BOOLEAN DEFAULT TRUE,
    id_proprietaire INT NOT NULL,
    FOREIGN KEY (id_categorie) REFERENCES categories(id),
    FOREIGN KEY (id_proprietaire) REFERENCES users(id)
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    id_vehicule INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    lieu_depart VARCHAR(100),
    lieu_retour VARCHAR(100),
    statut VARCHAR(50),
    FOREIGN KEY (id_client) REFERENCES users(id),
    FOREIGN KEY (id_vehicule) REFERENCES vehicules(id)
);

CREATE TABLE avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    id_vehicule INT NOT NULL,
    note INT CHECK (note BETWEEN 1 AND 5),
    commentaire TEXT,
    soft_deleted BOOLEAN DEFAULT FALSE,
    date_avis DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_client) REFERENCES users(id),
    FOREIGN KEY (id_vehicule) REFERENCES vehicules(id)
);

CREATE TABLE themes (
    id_theme INT AUTO_INCREMENT PRIMARY KEY,
    titre_theme VARCHAR(50) NOT NULL,
    description_theme VARCHAR(2500),
    actif BOOLEAN DEFAULT TRUE
);

CREATE TABLE articles (
    id_article INT AUTO_INCREMENT PRIMARY KEY,
    id_theme INT NOT NULL,
    id_client INT NOT NULL,
    titre_article VARCHAR(50) NOT NULL,
    contenu VARCHAR(5000),
    tags VARCHAR(200),
    date_publication DATE,
    status BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (id_theme) REFERENCES themes(id_theme),
    FOREIGN KEY (id_client) REFERENCES users(id)
);

CREATE TABLE commentaires (
    id_commentaire INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    id_article INT NOT NULL,
    titre_com VARCHAR(50),
    contenu_com VARCHAR(5000),
    date_commentaire DATE DEFAULT (CURRENT_DATE),
    soft_deleted BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (id_article) REFERENCES articles(id_article),
    FOREIGN KEY (id_client) REFERENCES users(id)
);

CREATE TABLE tags (
    id_tag INT AUTO_INCREMENT PRIMARY KEY,
    titre_tags VARCHAR(50)
);

CREATE TABLE article_tags (
    id_article INT NOT NULL,
    id_tag INT NOT NULL,
    PRIMARY KEY (id_article, id_tag),
    FOREIGN KEY (id_article) REFERENCES articles(id_article),
    FOREIGN KEY (id_tag) REFERENCES tags(id_tag)
);

-- Compatibility view: some legacy queries use the singular table name "article"
CREATE VIEW article AS SELECT * FROM articles;

-- Seed data
INSERT INTO users (nom, email, mot_de_passe_hash, date_creation, role) VALUES
('admin', 'admin@gmail.com', '$2y$12$B5FJvruKSTD5r3skSx1rtetobag.czuQdGEY3REkGR9GmWuqjNglG', '2025-12-16', 'admin');

INSERT INTO categories (nom, description) VALUES
('Voiture', 'Véhicules de tourisme'),
('Moto', 'Deux roues motorisées'),
('Utilitaire', 'Véhicules pour transport de marchandises');

INSERT INTO vehicules (modele, immatriculation, prix_jour, id_categorie, disponible, id_proprietaire) VALUES
('Toyota Yaris', 'AA-123-BB', 300.00, 1, TRUE, 1),
('Dacia Duster', 'CC-456-DD', 450.00, 1, TRUE, 1),
('Yamaha MT-07', 'EE-789-FF', 200.00, 2, TRUE, 1),
('Renault Kangoo', 'GG-111-HH', 500.00, 3, FALSE, 1);

INSERT INTO themes (titre_theme, description_theme, actif) VALUES
('Voitures électriques', 'Actualités et innovations sur les voitures électriques', TRUE),
('Entretien automobile', 'Conseils et bonnes pratiques pour l''entretien des voitures', TRUE),
('Comparatifs auto', 'Comparaison entre différents modèles de voitures', TRUE);

INSERT INTO articles (id_theme, id_client, titre_article, contenu, tags, date_publication, status) VALUES
(1, 1, 'CHANGER SON JOINT DE CULASSE', 'Le joint de culasse est l''un des composants les plus critiques de votre moteur. Ce dossier technique de 3000 mots détaille chaque étape : de la vidange du liquide de refroidissement jusqu''au serrage au couple spécifique des vis de culasse...', 'TUTO, MOTEUR, RÉPARATION', '2026-01-02', 1),
(1, 1, 'L''HÉRITAGE DE LA SKYLINE GT-R', 'Surnommée "Godzilla", la Nissan Skyline GT-R a dominé les circuits japonais avant de conquérir le monde. Nous analysons ici l''évolution du moteur RB26DETT et pourquoi cette voiture reste un investissement majeur aujourd''hui...', 'HISTOIRE, JDM, ICONE', '2026-01-04', 1),
(2, 1, 'LA MÉTHODE DES DEUX SEAUX', 'Le detailing ne s''improvise pas. Pour éviter les micro-rayures sur votre peinture noire vernie, la méthode des deux seaux est indispensable. Voici comment préparer votre eau, choisir votre gant en microfibre et sécher sans contact...', 'NETTOYAGE, DETAILING, LOOK', '2026-01-05', 1),
(3, 1, 'COMPRENDRE LES CODES OBD-II', 'Votre voyant moteur est allumé ? Pas de panique. Ce guide explique comment lire les codes d''erreur avec une interface ELM327 et interpréter les codes P0xxx pour diagnostiquer un mélange trop pauvre ou un raté d''allumage...', 'TECH, DIAGNOSTIC, DIY', '2026-01-07', 1);

INSERT INTO tags (titre_tags) VALUES
('Économique'),
('SUV'),
('Automatique'),
('Diesel'),
('Essence'),
('Électrique'),
('Familiale'),
('Luxe');

INSERT INTO article_tags (id_article, id_tag) VALUES
(1, 1), (1, 7),
(2, 8), (2, 7),
(3, 3), (3, 4),
(4, 5), (4, 6);
