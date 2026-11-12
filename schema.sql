BEGIN;

-- ---------------------------------------------------------------------
-- DROP ALL TABLES
-- ---------------------------------------------------------------------

DROP TABLE IF EXISTS
    TOURNAMENT,
    NOTIFICATION,
    REPORT,
    RESERVATION,
    ADHESION,
    GENERAL_ASSEMBLY,
    POOL_TABLE,
    POINT,
    PURCHASE,
    ACCOUNT,
    SCHEDULE,
    ROOM,
    INVENTORY,
    CLUB
CASCADE;

-- ---------------------------------------------------------------------
-- CLUB — root entity, owns rooms and inventory
-- ---------------------------------------------------------------------
CREATE TABLE CLUB (
    club_id     SERIAL PRIMARY KEY,
    name        VARCHAR(150) NOT NULL
);

-- ---------------------------------------------------------------------
-- INVENTORY — inventory item belonging to a CLUB
-- ---------------------------------------------------------------------
CREATE TABLE INVENTORY (
    inventory_id        SERIAL PRIMARY KEY,
    name                VARCHAR(150) NOT NULL,
    category            VARCHAR(100),
    remaining_quantity  INTEGER NOT NULL DEFAULT 0 CHECK (remaining_quantity >= 0),
    minimum_quantity    INTEGER NOT NULL DEFAULT 0 CHECK (minimum_quantity >= 0),
    club_id             INTEGER NOT NULL,

    CONSTRAINT fk_inventory_club FOREIGN KEY (club_id)
        REFERENCES CLUB (club_id) ON DELETE RESTRICT
);

-- ---------------------------------------------------------------------
-- ROOM — physical room belonging to a CLUB
-- ---------------------------------------------------------------------
CREATE TABLE ROOM (
    room_id     SERIAL PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    street      VARCHAR(150) NOT NULL,
    city        VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20)  NOT NULL,
    club_id     INTEGER NOT NULL,

    CONSTRAINT fk_room_club FOREIGN KEY (club_id)
        REFERENCES CLUB (club_id) ON DELETE RESTRICT
);

-- ---------------------------------------------------------------------
-- SCHEDULE — recurring weekly opening hours for a ROOM
-- ---------------------------------------------------------------------
CREATE TABLE SCHEDULE (
    schedule_id SERIAL PRIMARY KEY,
    day_of_week SMALLINT NOT NULL CHECK (day_of_week BETWEEN 0 AND 6),
    open_time   TIME NOT NULL,
    close_time  TIME NOT NULL,
    room_id     INTEGER NOT NULL,

    CONSTRAINT fk_schedule_room FOREIGN KEY (room_id)
        REFERENCES ROOM (room_id) ON DELETE CASCADE,

    CONSTRAINT chk_schedule_hours CHECK (close_time > open_time)
);

-- ---------------------------------------------------------------------
-- ACCOUNT — platform user
-- ---------------------------------------------------------------------
CREATE TABLE ACCOUNT (
    account_id       SERIAL PRIMARY KEY,
    first_name       VARCHAR(100) NOT NULL,
    last_name        VARCHAR(100) NOT NULL,
    birth_date       DATE,
    street           VARCHAR(150),
    city             VARCHAR(100),
    postal_code      VARCHAR(20),
    phone_number     VARCHAR(20),
    email            VARCHAR(255) NOT NULL UNIQUE,
    password_hash    VARCHAR(255) NOT NULL,
    is_email         BOOLEAN NOT NULL DEFAULT TRUE,
    is_admin         BOOLEAN NOT NULL DEFAULT FALSE,
    is_tournament    BOOLEAN NOT NULL DEFAULT TRUE,
    status           VARCHAR(20)
);

-- ---------------------------------------------------------------------
-- PURCHASE — a purchase transaction against a INVENTORY item
-- ---------------------------------------------------------------------
CREATE TABLE PURCHASE (
    purchase_id     SERIAL PRIMARY KEY,
    purchase_date   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    quantity        INTEGER NOT NULL CHECK (quantity > 0),
    price           NUMERIC(10,2) NOT NULL CHECK (price >= 0),
    inventory_id    INTEGER NOT NULL,

    CONSTRAINT fk_purchase_inventory FOREIGN KEY (inventory_id)
        REFERENCES INVENTORY (inventory_id) ON DELETE RESTRICT
);

-- ---------------------------------------------------------------------
-- POINT — a coordinate marker inside a ROOM
-- ---------------------------------------------------------------------
CREATE TABLE POINT (
    point_id    SERIAL PRIMARY KEY,
    number      INTEGER NOT NULL,
    x_position  INTEGER NOT NULL,
    y_position  INTEGER NOT NULL,
    room_id     INTEGER NOT NULL,

    CONSTRAINT fk_point_room FOREIGN KEY (room_id)
        REFERENCES ROOM (room_id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- POOL_TABLE — physical billiard table placed inside a ROOM
-- ---------------------------------------------------------------------
CREATE TABLE POOL_TABLE (
    pool_table_id     SERIAL PRIMARY KEY,
    number            INTEGER NOT NULL,
    style             VARCHAR(100),
    x_position        INTEGER NOT NULL,
    y_position        INTEGER NOT NULL,
    room_id           INTEGER NOT NULL,

    CONSTRAINT fk_pooltable_room FOREIGN KEY (room_id)
        REFERENCES ROOM (room_id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- GENERAL_ASSEMBLY — a scheduled general assembly held in a ROOM
-- ---------------------------------------------------------------------
CREATE TABLE GENERAL_ASSEMBLY (
    general_assembly_id  SERIAL PRIMARY KEY,
    name                 VARCHAR(150) NOT NULL,
    start_date           TIMESTAMP NOT NULL,
    duration             INTEGER NOT NULL,
    room_id              INTEGER NOT NULL,

    CONSTRAINT fk_generalassembly_room FOREIGN KEY (room_id)
        REFERENCES ROOM (room_id) ON DELETE RESTRICT
);

-- ---------------------------------------------------------------------
-- ADHESION — associative entity resolving CLUB <-> ACCOUNT membership
-- ---------------------------------------------------------------------
CREATE TABLE ADHESION (
    club_id            INTEGER NOT NULL,
    account_id         INTEGER NOT NULL,
    adhesion_date      DATE NOT NULL DEFAULT CURRENT_DATE,
    adhesion_form      BYTEA,
    adhesion_file_name VARCHAR(255),
    state              VARCHAR(30) NOT NULL DEFAULT 'pending',

    PRIMARY KEY (club_id, account_id),

    CONSTRAINT fk_adhesion_club FOREIGN KEY (club_id)
        REFERENCES CLUB (club_id) ON DELETE CASCADE,

    CONSTRAINT fk_adhesion_account FOREIGN KEY (account_id)
        REFERENCES ACCOUNT (account_id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- RESERVATION — an ACCOUNT booking a BILLARD_TABLE for a time slot
-- ---------------------------------------------------------------------
CREATE TABLE RESERVATION (
    reservation_id    SERIAL PRIMARY KEY,
    start_date        TIMESTAMP NOT NULL,
    duration          INTEGER NOT NULL CHECK (duration > 0),
    is_tournament     BOOLEAN NOT NULL DEFAULT FALSE,
    pool_table_id     INTEGER NOT NULL,
    account_id        INTEGER NOT NULL,

    CONSTRAINT fk_reservation_pooltable FOREIGN KEY (pool_table_id)
        REFERENCES POOL_TABLE (pool_table_id) ON DELETE RESTRICT,

    CONSTRAINT fk_reservation_account FOREIGN KEY (account_id)
        REFERENCES ACCOUNT (account_id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- REPORT — an ACCOUNT-filed issue report about a BILLARD_TABLE
-- ---------------------------------------------------------------------
CREATE TABLE REPORT (
    report_id         SERIAL PRIMARY KEY,
    description       TEXT,
    report_date       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    state             VARCHAR(30) NOT NULL DEFAULT 'open',
    pool_table_id     INTEGER NOT NULL,
    account_id        INTEGER NOT NULL,

    CONSTRAINT fk_report_pooltable FOREIGN KEY (pool_table_id)
        REFERENCES POOL_TABLE (pool_table_id) ON DELETE RESTRICT,

    CONSTRAINT fk_report_account FOREIGN KEY (account_id)
        REFERENCES ACCOUNT (account_id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- NOTIFICATION — a notification sent to an ACCOUNT
-- ---------------------------------------------------------------------
CREATE TABLE NOTIFICATION (
    notification_id     SERIAL PRIMARY KEY,
    description         TEXT,
    notification_date   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_read             BOOLEAN NOT NULL DEFAULT FALSE,
    account_id          INTEGER NOT NULL,

    CONSTRAINT fk_notification_account FOREIGN KEY (account_id)
        REFERENCES ACCOUNT (account_id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- TOURNAMENT — a small tournament organised by the club
-- ---------------------------------------------------------------------
CREATE TABLE TOURNAMENT (
    tournament_id  SERIAL PRIMARY KEY,
    name           VARCHAR(150) NOT NULL,
    format         VARCHAR(50)  NOT NULL DEFAULT 'direct_elimination',
    start_date     TIMESTAMP    NOT NULL,
    duration       INTEGER      NOT NULL CHECK (duration > 0),
    status         VARCHAR(30)  NOT NULL DEFAULT 'registration'
);

-- ---------------------------------------------------------------------
-- Indexes on foreign keys
-- ---------------------------------------------------------------------
CREATE INDEX idx_inventory_club           ON INVENTORY (club_id);
CREATE INDEX idx_room_club                ON ROOM (club_id);
CREATE INDEX idx_schedule_room            ON SCHEDULE (room_id);
CREATE INDEX idx_purchase_inventory       ON PURCHASE (inventory_id);
CREATE INDEX idx_point_room               ON POINT (room_id);
CREATE INDEX idx_pooltable_room           ON POOL_TABLE (room_id);
CREATE INDEX idx_generalassembly_room     ON GENERAL_ASSEMBLY (room_id);
CREATE INDEX idx_adhesion_account         ON ADHESION (account_id);
CREATE INDEX idx_reservation_pooltable    ON RESERVATION (pool_table_id);
CREATE INDEX idx_reservation_account      ON RESERVATION (account_id);
CREATE INDEX idx_report_pooltable         ON REPORT (pool_table_id);
CREATE INDEX idx_report_account           ON REPORT (account_id);
CREATE INDEX idx_notification_account     ON NOTIFICATION (account_id);

COMMIT;
