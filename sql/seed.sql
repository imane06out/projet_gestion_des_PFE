
USE lsi_pfe_db;

-- 1. Ajouter deux encadrants et trois etudiants
-- Mot de passe de test pour tous les comptes : password

INSERT INTO users (nom, email, password_hash, role)
VALUES
('Encadrant 1', 'encadrant1@fstt.ac.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'encadrant'),

('Encadrant 2', 'encadrant2@fstt.ac.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'encadrant'),

('Etudiant 1', 'etudiant1@fstt.ac.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant'),

('Etudiant 2', 'etudiant2@fstt.ac.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant'),

('Etudiant 3', 'etudiant3@fstt.ac.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant');


-- 2. Ajouter quatre sujets PFE
-- Les sujets 1 et 3 sont disponibles
-- Les sujets 2 et 4 sont reserves

INSERT INTO sujets_pfe
(titre, description, technologies, encadrant_id, etudiant_id, statut)
VALUES
(
    'Application de gestion des etudiants',
    'Developpement d une application pour gerer les etudiants.',
    'PHP, MySQL, HTML, CSS',
    1, NULL, 'disponible'
),
(
    'Plateforme de gestion des projets',
    'Creation d une plateforme de gestion des projets PFE.',
    'PHP, MySQL, JavaScript',
    1, 3, 'reserve'
),
(
    'Systeme de gestion de bibliotheque',
    'Application pour gerer les livres et les emprunts.',
    'PHP, MySQL',
    2, NULL, 'disponible'
),
(
    'Application de suivi des stages',
    'Developpement d une application de suivi des stages.',
    'PHP, MySQL, Bootstrap',
    2, 4, 'reserve'
);
