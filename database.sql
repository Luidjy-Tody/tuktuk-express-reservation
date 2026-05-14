CREATE DATABASE IF NOT EXISTS tuktuk_express;
USE tuktuk_express;

DROP TABLE IF EXISTS reservations_refusees;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS chauffeurs;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('client', 'chauffeur', 'admin') NOT NULL,
    statut ENUM('actif', 'inactif') DEFAULT 'actif'
);

CREATE TABLE chauffeurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    telephone VARCHAR(30),
    photo_profil VARCHAR(255),
    photo_tuktuk VARCHAR(255),
    disponible TINYINT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    chauffeur_id INT NULL,
    depart VARCHAR(150) NOT NULL,
    destination VARCHAR(150) NOT NULL,
    date_reservation DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en attente', 'acceptée', 'refusée', 'terminée') DEFAULT 'en attente',
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(id) ON DELETE SET NULL
);

CREATE TABLE reservations_refusees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    chauffeur_id INT NOT NULL,
    date_refus DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (reservation_id, chauffeur_id),
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(id) ON DELETE CASCADE
);

INSERT INTO users (nom, email, password, role, statut) VALUES
('Admin', 'admin@example.com', '123456', 'admin', 'actif'),
('Ahmed Ibrahim', 'ahmed@tuktuk.com', '123456', 'chauffeur', 'actif'),
('Mohamed Alami', 'mohamed@tuktuk.com', '123456', 'chauffeur', 'actif'),
('Hassan Rachid', 'hassan@tuktuk.com', '123456', 'chauffeur', 'inactif'),
('Sarah Martin', 'sarah@example.com', '123456', 'client', 'actif');

INSERT INTO chauffeurs (user_id, telephone, photo_profil, photo_tuktuk, disponible) VALUES
(2, '+212 6 12 34 56 78', 'public/assets/uploads/Ahmed.png', 'public/assets/uploads/6a0614b96d80d.png', 1),
(3, NULL, 'public/assets/uploads/Mohamed.png', 'public/assets/uploads/6a06151a9e4c0.png', 1),
(4, '+212 6 55 44 33 22', 'public/assets/uploads/Hassan.png', 'public/assets/uploads/6a0614519a5a8.png', 0);