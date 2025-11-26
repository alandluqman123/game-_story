-- Game Store Database Schema

-- Users table
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Games table
CREATE TABLE games (
    game_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    original_price DECIMAL(10, 2),
    discount_percentage INT DEFAULT 0,
    platform ENUM('PC', 'Xbox', 'PlayStation', 'Nintendo') NOT NULL,
    category VARCHAR(50),
    publisher VARCHAR(100),
    release_date DATE,
    image_url VARCHAR(500),
    stock_quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_platform (platform),
    INDEX idx_category (category)
);

-- Shopping Cart table
CREATE TABLE shopping_cart (
    cart_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_game (user_id, game_id),
    INDEX idx_user_id (user_id)
);

-- Orders table
CREATE TABLE orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    tax_amount DECIMAL(10, 2) NOT NULL,
    subtotal_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Processing', 'Completed', 'Cancelled') DEFAULT 'Pending',
    payment_method ENUM('Credit Card', 'Debit Card', 'PayPal', 'Apple Pay') NOT NULL,
    shipping_address TEXT,
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE RESTRICT,
    INDEX idx_user_id (user_id),
    INDEX idx_order_date (order_date),
    INDEX idx_status (status)
);

-- Order Items table
CREATE TABLE order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    game_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE RESTRICT,
    INDEX idx_order_id (order_id)
);

-- Wishlist table
CREATE TABLE wishlist (
    wishlist_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_game_wishlist (user_id, game_id),
    INDEX idx_user_id (user_id)
);

-- Reviews table
CREATE TABLE reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_game_review (user_id, game_id),
    INDEX idx_game_id (game_id),
    INDEX idx_rating (rating)
);

-- Payment Information table
CREATE TABLE payment_info (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    card_holder_name VARCHAR(100),
    card_last_four CHAR(4),
    expiry_month INT,
    expiry_year INT,
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
);

-- Sample data for games
INSERT INTO games (title, description, price, original_price, discount_percentage, platform, category, publisher, image_url) VALUES
('ARC RAIDERS PC', 'An exciting arcade game experience', 25.99, 30.99, 16, 'PC', 'pc', 'Game Studio', 'https://via.placeholder.com/250x300'),
('MINECRAFT: JAVA & BEDROCK EDITION PC (WW)', 'Build and explore infinite worlds', 12.99, 24.99, 48, 'PC', 'pc', 'Mojang', 'https://via.placeholder.com/250x300'),
('BATTLEFIELD 6 XBOX SERIES X|S', 'Intense multiplayer warfare', 47.99, 69.99, 31, 'Xbox', 'xbox', 'EA Games', 'https://via.placeholder.com/250x300'),
('CLAIR OBSCUR: EXPEDITION 33 PC', 'Epic adventure through darkness', 20.99, 29.99, 50, 'PC', 'pc', 'Game Publisher', 'https://via.placeholder.com/250x300'),
('EA SPORTS FC 26 XBOX ONE & XBOX SERIES X|S', 'Ultimate football gaming experience', 28.99, 69.99, 59, 'Xbox', 'xbox', 'EA Sports', 'https://via.placeholder.com/250x300'),
('ASSETTO CORSA RALLY PC', 'Realistic racing simulator', 34.99, 49.99, 30, 'PC', 'pc', 'Kunos Simulazioni', 'https://via.placeholder.com/250x300'),
('NO MAN\'S SKY PLAYSTATION 5', 'Explore the universe', 19.99, 39.99, 50, 'PlayStation', 'playstation', 'Hello Games', 'https://via.placeholder.com/250x300'),
('HELLDIVERS 2 PLAYSTATION', 'Cooperative battle arena', 15.99, 39.99, 60, 'PlayStation', 'playstation', 'Sony Interactive', 'https://via.placeholder.com/250x300');
