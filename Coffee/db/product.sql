CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL, -- Added quantity column
    image_path VARCHAR(255) NOT NULL,
    user_id INT, -- Foreign key to reference users table
    FOREIGN KEY (user_id) REFERENCES users(user_id) -- Define the foreign key
);


INSERT INTO products (name, price, image_path) VALUES
('Espresso', 3.00, 'images/coffee1.jpg'),
('Cappuccino', 4.50, 'images/coffee2.jpg'),
('Latte', 4.00, 'images/coffee3.jpg'),
('Mocha', 4.75, 'images/coffee4.jpg'),
('Americano', 3.50, 'images/coffee5.jpg'),
('Macchiato', 4.25, 'images/coffee6.jpg');
