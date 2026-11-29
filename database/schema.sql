-- AirAsia Rewards Redemption System - HW4 schema
-- Table names, column names, data types, sizes, and NULL rules follow the AirAsia Requirements Document.
-- Relationships follow the Requirements Document ERD:
--   USER 1 --< ACCOUNT (userId), ACCOUNT 1 --< REDEMPTION (accountId), GIFTCARD 1 --< REDEMPTION (cardId)
-- Primary keys are written as INTEGER PRIMARY KEY AUTOINCREMENT, which is how SQLite
-- implements an auto-generated int primary key ("Auto = YES"). SQLite does not allow a size on this column.
-- SQLite enforces FOREIGN KEY rules only when "PRAGMA foreign_keys = ON" is set (done in includes/db.php).
-- Running this file DROPS and recreates the tables (it resets all data). Run seed.sql afterward.

DROP TABLE IF EXISTS REDEMPTION;
DROP TABLE IF EXISTS GIFTCARD;
DROP TABLE IF EXISTS ACCOUNT;
DROP TABLE IF EXISTS USER;

-- USER table
CREATE TABLE USER (
    userId    INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    userName  VARCHAR(100) NOT NULL,
    password  VARCHAR(100) NOT NULL,
    firstName VARCHAR(100) NOT NULL,
    lastName  VARCHAR(100) NOT NULL,
    role      VARCHAR(100) NOT NULL
);

-- Usernames must be unique regardless of upper/lower case ("bsmith" and "BSmith" cannot both exist),
-- matching the duplicate-username check in cust-add.php. Users log in by username.
CREATE UNIQUE INDEX USER_userName_unique ON USER (userName COLLATE NOCASE);

-- ACCOUNT table (each account belongs to one USER)
CREATE TABLE ACCOUNT (
    accountId   INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    userId      INT(11) NOT NULL,
    accountType VARCHAR(100) NOT NULL,
    points      INT(50) NOT NULL,
    FOREIGN KEY (userId) REFERENCES USER (userId)
);

-- GIFTCARD table
CREATE TABLE GIFTCARD (
    cardId    INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    cardName  VARCHAR(100) NOT NULL,
    cardType  VARCHAR(100) NOT NULL,
    cardValue FLOAT(10) NOT NULL,
    points    INT(50) NOT NULL
);

-- REDEMPTION table (each redemption belongs to one ACCOUNT and one GIFTCARD)
CREATE TABLE REDEMPTION (
    redeemId       INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    date           VARCHAR(100) NOT NULL,
    accountId      INT(11) NOT NULL,
    cardId         INT(11) NOT NULL,
    pointsRedeemed INT(50) NOT NULL,
    FOREIGN KEY (accountId) REFERENCES ACCOUNT (accountId),
    FOREIGN KEY (cardId) REFERENCES GIFTCARD (cardId)
);
