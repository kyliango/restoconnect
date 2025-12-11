CREATE DATABASE IF NOT EXISTS restoconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restoconnect;

CREATE TABLE IF NOT EXISTS plats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    prix DECIMAL(10, 2) NOT NULL,
    categorie ENUM('entree', 'plat', 'dessert', 'boisson') NOT NULL,
    photo_url VARCHAR(255) DEFAULT 'https://placehold.co/600x400/2c3e50/FFF?text=Plat'
);

-- Données de test
INSERT INTO plats (nom, description, prix, categorie, photo_url) VALUES 
('Velouté de Potimarron', 'Crème onctueuse, éclats de châtaignes et huile de truffe.', 12.00, 'entree', 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=600&q=80'),
('Bœuf Bourguignon', 'Mijoté 7 heures, vin rouge de Bourgogne, carottes fondantes.', 24.50, 'plat', 'https://images.unsplash.com/photo-1534939561126-855b8675edd7?auto=format&fit=crop&w=600&q=80'),
('Tarte Tatin', 'Pommes caramélisées au beurre salé, crème fraîche d\'Isigny.', 9.00, 'dessert', 'https://images.unsplash.com/photo-1519915028121-7d3463d20b13?auto=format&fit=crop&w=600&q=80');