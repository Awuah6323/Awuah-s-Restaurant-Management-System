
CREATE DATABASE  restaurant_management_system;


USE restaurant_management_system;

CREATE TABLE  Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    blocked BOOLEAN DEFAULT FALSE,
    email VARCHAR(255) NOT NULL UNIQUE
);


CREATE TABLE  Customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone_number VARCHAR(50),
    email VARCHAR(255) NOT NULL UNIQUE,
    address VARCHAR(255),
    password VARCHAR(255) NOT NULL,
    loyalty_program_status BOOLEAN DEFAULT FALSE,
    blocked BOOLEAN DEFAULT FALSE
);
ALTER TABLE Customers
ADD COLUMN last_login DATETIME;

CREATE TABLE  Menu_Items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category ENUM('breakfast', 'lunch', 'dinner') NOT NULL,
    image_url VARCHAR(255)
);

CREATE TABLE  Orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10, 2),
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id)
);


CREATE TABLE  Order_Items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    item_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES Orders(order_id),
    FOREIGN KEY (item_id) REFERENCES Menu_Items(item_id)
);


CREATE TABLE  Inventory (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(255),
    stock_quantity INT,
    price DECIMAL(10, 2)
);


CREATE TABLE Reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    review_text TEXT,
    review_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id)
);


CREATE TABLE  Reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    reservation_date DATE,
    time TIME,
    guests INT,
    name VARCHAR(255),
    email VARCHAR(255),
    table_status ENUM('reserved', 'available', 'occupied') DEFAULT 'reserved',
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id)
);


CREATE TABLE  Reports (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    report_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id)
);
CREATE TABLE feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    feedback TEXT NOT NULL,
    feedback_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE
);

INSERT INTO Menu_Items (name, description, price, category, image_url)
VALUES
    ('Pancakes', 'Fluffy pancakes served with syrup and butter.', 5.99, 'breakfast', 'images/th.jpeg'),
    ('Omelette', '3-egg omelette with your choice of cheese, ham, and vegetables.', 7.49, 'breakfast', 'images/th1.jpeg'),
    ('French Toast', 'French toast with cinnamon and powdered sugar.', 6.99, 'breakfast', 'images/th2.jpeg'),
    ('Caesar Salad', 'Crisp romaine lettuce, parmesan, croutons, and Caesar dressing.', 8.99, 'lunch', 'images/th3.jpeg'),
    ('Cheeseburger', 'Juicy beef patty with cheddar cheese, lettuce, and tomato.', 10.99, 'lunch', 'images/th4.jpeg'),
    ('Chicken Sandwich', 'Grilled chicken sandwich with mayo, lettuce, and tomato.', 9.49, 'lunch', 'images/th5.jpeg'),
    ('Grilled Salmon', 'Grilled salmon fillet with lemon butter sauce.', 14.99, 'dinner', 'images/th6.jpeg'),
    ('Steak', 'Tender sirloin steak cooked to your preference.', 18.99, 'dinner', 'images/th7.jpeg'),
    ('Spaghetti Bolognese', 'Spaghetti with homemade Bolognese sauce.', 12.99, 'dinner', 'images/th8.jpeg');
select * from customers;

INSERT INTO Orders (customer_id, total, status) VALUES 
(1, 22.97, 'pending'),
(2, 28.48, 'pending'),
(3, 19.98, 'pending'),
(4, 16.97, 'pending');

select * from Orders;
-- Order Items
INSERT INTO Order_Items (order_id, item_id, quantity, price) VALUES 
(1, 1, 2, 5.99),  -- Pancakes
(1, 4, 1, 8.99),  -- Caesar Salad
(2, 5, 1, 10.99), -- Cheeseburger
(2, 6, 2, 9.49),  -- Chicken Sandwich
(3, 7, 1, 14.99), -- Grilled Salmon
(3, 9, 1, 12.99), -- Spaghetti Bolognese
(4, 2, 1, 7.49),  -- Omelette
(4, 8, 1, 18.99); -- Steak

select * from Order_Items;

-- Insert sample reservations for customers
INSERT INTO Reservations (customer_id, reservation_date, time, guests, name, email, table_status)
VALUES
    (1, '2024-09-15', '19:00:00', 2, 'Jehucal', 'jehucalcourserep@gmail.com', 'reserved'),
    (2, '2024-09-16', '12:00:00', 4, 'Henry', 'henry@gmail.com', 'reserved'),
    (3, '2024-09-17', '18:30:00', 3, 'Kofi', 'kofi@gmail.com', 'reserved'),
    (4, '2024-09-18', '20:00:00', 2, 'Sammy', 'sammy@gmail.com', 'reserved'),
    (5, '2024-09-19', '14:00:00', 5, 'Jeff', 'jeff@gmail.com', 'reserved'),
    (6, '2024-09-20', '16:00:00', 2, 'Richmond', 'richmond@gmail.com', 'reserved'),
    (7, '2024-09-21', '11:00:00', 3, 'Abednego', 'abed@gmail.com', 'reserved');
    
    
-- Insert sample data into the Inventory table
INSERT INTO Inventory (item_name, stock_quantity, price)
VALUES
    ('Pancakes', 100, 5.99),
    ('Omelette', 50, 7.49),
    ('French Toast', 75, 6.99),
    ('Caesar Salad', 30, 8.99),
    ('Cheeseburger', 60, 10.99),
    ('Chicken Sandwich', 40, 9.49),
    ('Grilled Salmon', 20, 14.99),
    ('Steak', 25, 18.99),
    ('Spaghetti Bolognese', 55, 12.99);

-- Insert sample data into the Reviews table
INSERT INTO Reviews (customer_id, rating, review_text, review_date)
VALUES
    (1, 5, 'Excellent service and food quality! Highly recommend.', '2024-09-01 14:30:00'),
    (2, 4, 'Great food, but the service could be faster.', '2024-09-02 18:00:00'),
    (3, 3, 'Food was okay, but the wait time was too long.', '2024-09-03 12:15:00'),
    (4, 2, 'Not satisfied with the food. It was cold when served.', '2024-09-04 20:45:00'),
    (5, 5, 'Amazing experience! Will definitely come back.', '2024-09-05 19:00:00'),
    (6, 4, 'Good food and ambiance, but the prices are a bit high.', '2024-09-06 13:30:00'),
    (7, 5, 'The best place to dine in the area. Loved it!', '2024-09-07 17:00:00');
    
    
    -- Insert sample data into the Reports table
INSERT INTO Reports (customer_id, report_date, title, description)
VALUES
    (1, '2024-09-01 14:30:00', 'Positive Feedback', 'The customer was very pleased with the service and food quality. Positive review received.'),
    (2, '2024-09-02 18:00:00', 'Service Improvement Needed', 'The customer noted that the service could be improved. Suggested faster service.'),
    (3, '2024-09-03 12:15:00', 'Long Wait Time', 'Customer reported a long wait time. Feedback on food quality was neutral.'),
    (4, '2024-09-04 20:45:00', 'Food Temperature Issue', 'Customer reported that the food was cold when served. Suggest improving food handling.'),
    (5, '2024-09-05 19:00:00', 'Excellent Dining Experience', 'Customer had an amazing experience and praised the food and service.'),
    (7, '2024-09-07 17:00:00', 'Highly Recommended', 'Customer highly recommends the restaurant and had a great dining experience.');

select * from customers where customer_id =10;
ALTER TABLE Orders MODIFY COLUMN status VARCHAR(10);

ALTER TABLE Orders MODIFY COLUMN status ENUM('pending', 'approved', 'completed', 'cancelled');



ALTER TABLE Customers
ADD COLUMN last_login DATETIME;

select* from orders;
select * from customers;




