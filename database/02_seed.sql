-- 02_seed.sql
USE touchepasauklaxon;

-- Agences (annexe)
INSERT INTO agencies (name) VALUES
('Paris'),('Lyon'),('Marseille'),('Toulouse'),('Nice'),('Nantes'),
('Strasbourg'),('Montpellier'),('Bordeaux'),('Lille'),('Rennes'),('Reims');

-- Utilisateurs (annexe)
-- Mot de passe temporaire: "Password123!"
-- Hash généré en PHP avec password_hash("Password123!", PASSWORD_DEFAULT)
SET @HASH = '$2y$12$PwZOZwIXKWBy/kKNSKHL3ex/dzQwCphQgQXj9wQXvLGFLhszts71m';

INSERT INTO users (last_name, first_name, phone, email, password_hash, is_admin) VALUES
('Martin','Alexandre','0612345678','alexandre.martin@email.fr',@HASH,0),
('Dubois','Sophie','0698765432','sophie.dubois@email.fr',@HASH,0),
('Bernard','Julien','0622446688','julien.bernard@email.fr',@HASH,0),
('Moreau','Camille','0611223344','camille.moreau@email.fr',@HASH,0),
('Lefèvre','Lucie','0777889900','lucie.lefevre@email.fr',@HASH,0),
('Leroy','Thomas','0655443322','thomas.leroy@email.fr',@HASH,0),
('Roux','Chloé','0633221199','chloe.roux@email.fr',@HASH,0),
('Petit','Maxime','0766778899','maxime.petit@email.fr',@HASH,0),
('Garnier','Laura','0688776655','laura.garnier@email.fr',@HASH,0),
('Dupuis','Antoine','0744556677','antoine.dupuis@email.fr',@HASH,0),
('Lefebvre','Emma','0699887766','emma.lefebvre@email.fr',@HASH,0),
('Fontaine','Louis','0655667788','louis.fontaine@email.fr',@HASH,0),
('Chevalier','Clara','0788990011','clara.chevalier@email.fr',@HASH,0),
('Robin','Nicolas','0644332211','nicolas.robin@email.fr',@HASH,0),
('Gauthier','Marine','0677889922','marine.gauthier@email.fr',@HASH,0),
('Fournier','Pierre','0722334455','pierre.fournier@email.fr',@HASH,0),
('Girard','Sarah','0688665544','sarah.girard@email.fr',@HASH,0),
('Lambert','Hugo','0611223366','hugo.lambert@email.fr',@HASH,0),
('Masson','Julie','0733445566','julie.masson@email.fr',@HASH,0),
('Henry','Arthur','0666554433','arthur.henry@email.fr',@HASH,0);

-- 1 compte admin (nécessaire pour le tableau de bord admin)
INSERT INTO users (last_name, first_name, phone, email, password_hash, is_admin)
VALUES ('Admin', 'Super', '0600000000', 'admin@touchepasauklaxon.local', @HASH, 1);
