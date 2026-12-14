DROP DATABASE IF EXISTS medialib;
DROP USER IF EXISTS 'web'@'%';

CREATE DATABASE medialib CHARACTER SET utf8mb4;
USE medialib;

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    auteur VARCHAR(100) NOT NULL
);

INSERT INTO livres (titre, auteur) VALUES
    ('Les Misérables', 'Victor Hugo'),
    ('L''Étranger', 'Albert Camus'),
    ('Le Petit Prince', 'Antoine de Saint-Exupéry'),
    ('Germinal', 'Émile Zola'),
    ('Vingt mille lieues sous les mers', 'Jules Verne'),
    ('Le Comte de Monte-Cristo', 'Alexandre Dumas');

CREATE TABLE adherents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mot_de_passe VARCHAR(64) NOT NULL
);

INSERT INTO adherents (nom, email, mot_de_passe) VALUES
    ('Camille Martin', 'camille.martin@mail.fr', MD5('soleil2024')),
    ('Yanis Benali', 'yanis.benali@mail.fr', MD5('azerty')),
    ('Léa Dubois', 'lea.dubois@mail.fr', MD5('medialib')),
    ('admin', 'admin@medialib.fr', MD5('Admin123!'));

CREATE TABLE avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    livre_id INT NOT NULL,
    texte TEXT NOT NULL,
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE USER 'web'@'%' IDENTIFIED BY 'Medialib-Web-2026';
GRANT SELECT, INSERT ON medialib.* TO 'web'@'%';
