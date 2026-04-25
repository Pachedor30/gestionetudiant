CREATE DATABASE IF NOT EXISTS gestion_etudiants;
USE gestion_etudiants;

DROP TABLE IF EXISTS filieres;

CREATE TABLE filieres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS etudiants;

CREATE TABLE etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    filiere_id INT NOT NULL,
    FOREIGN KEY (filiere_id) REFERENCES filieres(id) 
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO filieres (nom) VALUES 
('Informatique'),
('Réseaux et Télécommunications'),
('Génie Logiciel'),
('Data Science');

INSERT INTO etudiants (nom, prenom, filiere_id) VALUES 
('Dupont', 'Jean', 1),
('Martin', 'Marie', 3),
('Bernard', 'Paul', 2),
('Petit', 'Sophie', 4),
('Durand', 'Lucas', 1),
('Leroy', 'Emma', 3),
('Moreau', 'Hugo', 2),
('Laurent', 'Camille', 4);