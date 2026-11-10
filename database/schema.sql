-- ============================================================
-- Compagnon Billard - Schéma de base de données
-- MySQL / MariaDB (XAMPP)
-- ============================================================

CREATE DATABASE IF NOT EXISTS compagnon_billard
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE compagnon_billard;

-- ------------------------------------------------------------
-- Comptes (adhérents / administrateurs)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS account (
    account_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    first_name     VARCHAR(100) NOT NULL,
    last_name      VARCHAR(100) NOT NULL,
    birth_date     DATE         NULL,
    street         VARCHAR(255) NULL,
    city           VARCHAR(100) NULL,
    postal_code    VARCHAR(10)  NULL,
    phone_number   VARCHAR(30)  NULL,
    email          VARCHAR(190) NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,
    is_email       TINYINT(1)   NOT NULL DEFAULT 1,
    is_admin       TINYINT(1)   NOT NULL DEFAULT 0,
    is_tournament  TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (account_id),
    UNIQUE KEY uq_account_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Salles
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS room (
    room_id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name         VARCHAR(100) NOT NULL,
    street       VARCHAR(255) NOT NULL,
    city         VARCHAR(100) NOT NULL,
    postal_code  VARCHAR(10)  NOT NULL,
    club_id      INT UNSIGNED NULL,
    PRIMARY KEY (room_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tables de billard
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pool_table (
    pool_table_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    number        INT          NOT NULL,
    type          VARCHAR(50)  NULL,
    state         VARCHAR(30)  NOT NULL DEFAULT 'available',
    coX           INT          NOT NULL DEFAULT 0,
    coY           INT          NOT NULL DEFAULT 0,
    rotation      INT          NOT NULL DEFAULT 0,
    room_id       INT UNSIGNED NOT NULL,
    PRIMARY KEY (pool_table_id),
    KEY idx_table_room (room_id),
    CONSTRAINT fk_table_room FOREIGN KEY (room_id)
        REFERENCES room (room_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Horaires d'ouverture d'une salle (jour de semaine 0..6)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS schedule (
    schedule_id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    day_of_week  TINYINT      NOT NULL,
    open_time    TIME         NOT NULL,
    close_time   TIME         NOT NULL,
    room_id      INT UNSIGNED NOT NULL,
    PRIMARY KEY (schedule_id),
    KEY idx_schedule_room (room_id),
    CONSTRAINT fk_schedule_room FOREIGN KEY (room_id)
        REFERENCES room (room_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Réservations
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS reservation (
    reservation_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    start_date     DATETIME     NOT NULL,
    duration       INT          NOT NULL,          -- en minutes
    is_tournament  TINYINT(1)   NOT NULL DEFAULT 0,
    pool_table_id  INT UNSIGNED NOT NULL,
    account_id     INT UNSIGNED NOT NULL,
    PRIMARY KEY (reservation_id),
    KEY idx_reservation_table (pool_table_id),
    KEY idx_reservation_account (account_id),
    KEY idx_reservation_start (start_date),
    CONSTRAINT fk_reservation_table FOREIGN KEY (pool_table_id)
        REFERENCES pool_table (pool_table_id) ON DELETE CASCADE,
    CONSTRAINT fk_reservation_account FOREIGN KEY (account_id)
        REFERENCES account (account_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Données de démonstration
-- ------------------------------------------------------------
INSERT INTO account (first_name, last_name, email, password_hash, is_admin, is_tournament)
VALUES
    ('Laurent', 'Provot', 'l.provot@club63.fr', '', 1, 1),
    ('Alexis', 'Pavion', 'a.pavion@club63.fr', '', 0, 1);

INSERT INTO room (name, street, city, postal_code)
VALUES
    ('Salle du Puy-en-Velay', '12 rue des Billards', 'Puy-en-Velay', '43000'),
    ('Salle d''Yssingeaux', '14 rue des Billards', 'Yssingeaux', '43200');

INSERT INTO pool_table (number, type, state, coX, coY, rotation, room_id)
VALUES
    (1, 'Black Ball',   'available',   100, 100, 0, 1),
    (2, 'Black Ball',   'available',   300, 100, 0, 1),
    (3, 'Snooker',      'available',   500, 100, 0, 1),
    (4, 'Américain',    'out_of_order',700, 100, 0, 1),
    (5, 'Français',     'available',   100, 300, 0, 1),
    (6, 'Black Ball',   'available',   300, 300, 0, 1),
    (7, 'Black Ball',   'available',   100, 100, 0, 2),
    (8, 'Snooker',      'available',   300, 100, 0, 2);

INSERT INTO schedule (day_of_week, open_time, close_time, room_id)
VALUES
    (1, '14:00:00', '23:00:00', 1),
    (2, '14:00:00', '23:00:00', 1),
    (3, '14:00:00', '23:00:00', 1),
    (4, '14:00:00', '23:00:00', 1),
    (5, '14:00:00', '00:00:00', 1),
    (6, '10:00:00', '00:00:00', 1),
    (0, '10:00:00', '23:00:00', 1),
    (1, '14:00:00', '23:00:00', 2),
    (2, '14:00:00', '23:00:00', 2),
    (3, '14:00:00', '23:00:00', 2),
    (4, '14:00:00', '23:00:00', 2),
    (5, '14:00:00', '00:00:00', 2),
    (6, '10:00:00', '00:00:00', 2),
    (0, '10:00:00', '23:00:00', 2);

INSERT INTO reservation (start_date, duration, is_tournament, pool_table_id, account_id)
VALUES
    (NOW() + INTERVAL 2 DAY + INTERVAL 18 HOUR, 60,  0, 1, 1),
    (NOW() + INTERVAL 2 DAY + INTERVAL 20 HOUR, 120, 0, 2, 2);
