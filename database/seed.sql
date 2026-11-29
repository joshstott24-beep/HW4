-- AirAsia Rewards Redemption System - HW4 sample data
-- Run after schema.sql. The ACCOUNT and GIFTCARD records are unchanged from HW3.

-- 5 USER records. Passwords are stored as password_hash() (bcrypt) hashes, never as plain text.
-- userId values 1-5 match the userId values already used by the HW3 ACCOUNT records.
-- Test logins (plain text shown here for grading only):
--   bsmith / mysecret     (Admin, required by HW4)
--   pjones / acrobat      (Customer, required by HW4)
--   mgarcia / Garcia2026! (Customer)
--   tnguyen / Nguyen2026! (Customer)
--   alee / Lee2026!       (Customer)
INSERT INTO USER (userId, userName, password, firstName, lastName, role) VALUES (1, 'bsmith', '$2y$10$qaV5gu/O1eGv4OwywhMH8.C2Cr2ginlAju2aab/Vfv3KKOUuw/Sxe', 'Brian', 'Smith', 'Admin');
INSERT INTO USER (userId, userName, password, firstName, lastName, role) VALUES (2, 'pjones', '$2y$10$acvQAZEdvHKsTY5jvOF/BuM4DbKH7Y43yBeVeDf7AnskSJRy1.kBi', 'Paula', 'Jones', 'Customer');
INSERT INTO USER (userId, userName, password, firstName, lastName, role) VALUES (3, 'mgarcia', '$2y$10$pa1skdKF3FWiUepqDy0K7eYCBsARyCUdojooKO3WHh8IgsxYfjcp.', 'Maria', 'Garcia', 'Customer');
INSERT INTO USER (userId, userName, password, firstName, lastName, role) VALUES (4, 'tnguyen', '$2y$10$loImLOaY2qIDisD8ymTiaOiOAVRYr4DKA9xi0SFozQi1c.ToadPz.', 'Tuan', 'Nguyen', 'Customer');
INSERT INTO USER (userId, userName, password, firstName, lastName, role) VALUES (5, 'alee', '$2y$10$FNgVm1haWGuZG2rfOlSF1uBg0dosTpvm6DRMsBul8KKQP9c9naFye', 'Amy', 'Lee', 'Customer');

-- 5 ACCOUNT records
INSERT INTO ACCOUNT (userId, accountType, points) VALUES (1, 'Standard', 12000);
INSERT INTO ACCOUNT (userId, accountType, points) VALUES (2, 'Standard', 3500);
INSERT INTO ACCOUNT (userId, accountType, points) VALUES (3, 'Premium', 48000);
INSERT INTO ACCOUNT (userId, accountType, points) VALUES (4, 'Standard', 800);
INSERT INTO ACCOUNT (userId, accountType, points) VALUES (5, 'Premium', 25500);

-- 20 GIFTCARD records (100 points = $1.00 of card value)
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Coffee Shop Gift Card', 'Food & Beverage', 10.00, 1000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Bookstore Gift Card', 'Retail', 25.00, 2500);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Restaurant Gift Card', 'Food & Beverage', 30.00, 3000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Electronics Store Gift Card', 'Electronics', 50.00, 5000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Bakery Gift Card', 'Food & Beverage', 15.00, 1500);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Pizza Restaurant Gift Card', 'Food & Beverage', 20.00, 2000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Bubble Tea Gift Card', 'Food & Beverage', 10.00, 1000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Clothing Store Gift Card', 'Retail', 40.00, 4000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Department Store Gift Card', 'Retail', 75.00, 7500);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Home Goods Gift Card', 'Retail', 35.00, 3500);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Sporting Goods Gift Card', 'Retail', 50.00, 5000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Movie Theater Gift Card', 'Entertainment', 20.00, 2000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Streaming Service Gift Card', 'Entertainment', 15.00, 1500);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Music Store Gift Card', 'Entertainment', 25.00, 2500);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Spa and Wellness Gift Card', 'Entertainment', 60.00, 6000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Hotel Stay Gift Card', 'Travel', 100.00, 10000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Airport Lounge Gift Card', 'Travel', 45.00, 4500);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Ride Share Gift Card', 'Travel', 20.00, 2000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Gaming Store Gift Card', 'Electronics', 30.00, 3000);
INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES ('Mobile Accessories Gift Card', 'Electronics', 25.00, 2500);
