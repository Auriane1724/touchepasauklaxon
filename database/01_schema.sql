-- 01_schema.sql
-- Base : Touche pas au klaxon

CREATE DATABASE IF NOT EXISTS touchepasauklaxon
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE touchepasauklaxon;

-- Employés (fournis par RH : pas de création/modif/suppression via l'app) :contentReference[oaicite:2]{index=2}
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  last_name VARCHAR(100) NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Agences (villes) : admin seul peut CRUD 
CREATE TABLE IF NOT EXISTS agencies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Trajets : départ/arrivée, dates, places, auteur (personne à contacter) :contentReference[oaicite:4]{index=4}
CREATE TABLE IF NOT EXISTS trips (
  id INT AUTO_INCREMENT PRIMARY KEY,

  departure_agency_id INT NOT NULL,
  arrival_agency_id INT NOT NULL,

  departure_at DATETIME NOT NULL,
  arrival_at DATETIME NOT NULL,

  total_seats INT NOT NULL,
  available_seats INT NOT NULL,

  author_user_id INT NOT NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_trips_departure_agency
    FOREIGN KEY (departure_agency_id) REFERENCES agencies(id)
    ON DELETE RESTRICT,

  CONSTRAINT fk_trips_arrival_agency
    FOREIGN KEY (arrival_agency_id) REFERENCES agencies(id)
    ON DELETE RESTRICT,

  CONSTRAINT fk_trips_author_user
    FOREIGN KEY (author_user_id) REFERENCES users(id)
    ON DELETE RESTRICT,

  CONSTRAINT chk_seats_ok CHECK (available_seats >= 0 AND available_seats <= total_seats),
  CONSTRAINT chk_dates_ok CHECK (arrival_at > departure_at),
  CONSTRAINT chk_agencies_ok CHECK (departure_agency_id <> arrival_agency_id)
) ENGINE=InnoDB;
