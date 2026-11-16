-- AirAsia Rewards Redemption System - HW3 sample data
-- Run after schema.sql.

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
