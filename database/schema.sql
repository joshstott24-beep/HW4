-- AirAsia Rewards Redemption System - HW3 schema
-- Table names, column names, data types, sizes, and NULL rules follow the AirAsia Requirements Document.
-- Primary keys are written as INTEGER PRIMARY KEY AUTOINCREMENT, which is how SQLite
-- implements an auto-generated int primary key ("Auto = YES"). SQLite does not allow a size on this column.
-- Running this file DROPS and recreates the tables (it resets all data). Run seed.sql afterward.

DROP TABLE IF EXISTS GIFTCARD;
DROP TABLE IF EXISTS ACCOUNT;

-- ACCOUNT table (required now for the HW4 rewards redemption work)
-- userId will reference the USER table, which is added in HW4.
CREATE TABLE ACCOUNT (
    accountId   INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    userId      INT(11) NOT NULL,
    accountType VARCHAR(100) NOT NULL,
    points      INT(50) NOT NULL
);

-- GIFTCARD table
CREATE TABLE GIFTCARD (
    cardId    INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    cardName  VARCHAR(100) NOT NULL,
    cardType  VARCHAR(100) NOT NULL,
    cardValue FLOAT(10) NOT NULL,
    points    INT(50) NOT NULL
);
