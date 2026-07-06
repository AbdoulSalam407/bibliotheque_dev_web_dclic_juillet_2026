-- Base de données : bibliotheque
CREATE DATABASE IF NOT EXISTS bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliotheque;

CREATE TABLE IF NOT EXISTS livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    description TEXT,
    maison_edition VARCHAR(100),
    nombre_exemplaire INT DEFAULT 1
);

CREATE TABLE IF NOT EXISTS lecteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE IF NOT EXISTS liste_lecture (
    id_livre INT NOT NULL,
    id_lecteur INT NOT NULL,
    date_emprunt DATE,
    date_retour DATE,
    PRIMARY KEY (id_livre, id_lecteur),
    FOREIGN KEY (id_livre) REFERENCES livres(id) ON DELETE CASCADE,
    FOREIGN KEY (id_lecteur) REFERENCES lecteurs(id) ON DELETE CASCADE
);

-- Données de démonstration
INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire) VALUES
('Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un pilote d\'avion qui tombe en panne dans le désert du Sahara rencontre un mystérieux petit garçon.', 'Gallimard', 5),
('1984', 'George Orwell', 'Dans un futur dystopique, Winston Smith vit dans un État totalitaire où Big Brother surveille tout.', 'Secker & Warburg', 3),
('L\'Étranger', 'Albert Camus', 'Meursault, un Français vivant en Algérie, tue un Arabe sur une plage et est condamné à mort.', 'Gallimard', 4),
('Les Misérables', 'Victor Hugo', 'L\'histoire de Jean Valjean, un ancien forçat qui cherche à se racheter dans la France du XIXe siècle.', 'A. Lacroix', 2),
('Madame Bovary', 'Gustave Flaubert', 'Emma Bovary, femme d\'un médecin de campagne, rêve d\'une vie plus romanesque et passionnée.', 'Revue de Paris', 3),
('Le Rouge et le Noir', 'Stendhal', 'Julien Sorel, jeune homme ambitieux d\'origine modeste, cherche à s\'élever dans la société.', 'Levavasseur', 2),
('Voyage au bout de la nuit', 'Louis-Ferdinand Céline', 'Ferdinand Bardamu traverse la Première Guerre mondiale, l\'Afrique coloniale et l\'Amérique.', 'Gallimard', 1),
('Notre-Dame de Paris', 'Victor Hugo', 'L\'histoire de Quasimodo, le sonneur de cloches bossu de Notre-Dame de Paris.', 'Charles Gosselin', 4);

INSERT INTO lecteurs (nom, prenom, email) VALUES
('Dupont', 'Marie', 'marie.dupont@email.com'),
('Martin', 'Jean', 'jean.martin@email.com');
