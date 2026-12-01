-- sql/keyspace_db.sql
-- Creates the KeySpace database and its accounts table.
-- Import in phpMyAdmin (Import tab) or run: mysql -u root < sql/keyspace_db.sql

CREATE DATABASE IF NOT EXISTS keyspace_db
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE keyspace_db;

CREATE TABLE IF NOT EXISTS accounts (
    user_id        INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    full_name      VARCHAR(60)   NOT NULL,
    email          VARCHAR(120)  NOT NULL,
    password_hash  VARCHAR(255)  NOT NULL,
    created_at     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login_at  DATETIME      NULL,
    PRIMARY KEY (user_id),
    UNIQUE KEY accounts_email_unique (email)
) ENGINE=InnoDB;
