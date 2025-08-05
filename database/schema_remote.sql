-- EtsyClone Database Schema for Remote Database
-- This file is for importing into an existing database

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    profile_image VARCHAR(255),
    bio TEXT,
    is_seller BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    slug VARCHAR(100) UNIQUE,
    parent_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2),
    discount DECIMAL(5,2) DEFAULT 0,
    category_id INT,
    seller_id INT NOT NULL,
    image VARCHAR(255),
    images TEXT, -- JSON array of additional images
    stock_quantity INT DEFAULT 0,
    views INT DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0,
    review_count INT DEFAULT 0,
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive', 'sold_out') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_address TEXT NOT NULL,
    billing_address TEXT,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    shipping_method VARCHAR(100),
    tracking_number VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Wishlist table
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist_item (user_id, product_id)
);

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_review (product_id, user_id)
);

-- Insert sample categories (only if they don't exist)
INSERT IGNORE INTO categories (name, description, slug, image) VALUES
('Handmade', 'Unique handmade items created with love and care', 'handmade', 'handmade.jpg'),
('Jewelry', 'Beautiful jewelry pieces for every occasion', 'jewelry', 'jewelry.jpg'),
('Home & Living', 'Decor and furniture for your perfect home', 'home-living', 'home-living.jpg'),
('Clothing', 'Fashion items for all styles and sizes', 'clothing', 'clothing.jpg'),
('Digital Products', 'Digital downloads and printables', 'digital-products', 'digital-products.jpg'),
('Craft Supplies', 'Materials and tools for your creative projects', 'craft-supplies', 'craft-supplies.jpg'),
('Vintage', 'Timeless vintage treasures', 'vintage', 'vintage.jpg'),
('Weddings', 'Everything you need for your special day', 'weddings', 'weddings.jpg'),
('Toys & Games', 'Fun and educational toys for all ages', 'toys-games', 'toys-games.jpg'),
('Art', 'Original artwork and prints', 'art', 'art.jpg');

-- Insert sample users (only if they don't exist)
INSERT IGNORE INTO users (username, email, password, full_name, is_seller) VALUES
('admin', 'admin@etsyclone.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', TRUE),
('seller1', 'seller1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Seller', TRUE),
('buyer1', 'buyer1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Buyer', FALSE);

-- Insert sample products (only if they don't exist)
INSERT IGNORE INTO products (name, description, price, original_price, discount, category_id, seller_id, image, stock_quantity, featured) VALUES
('Handmade Ceramic Mug', 'Beautiful handcrafted ceramic mug perfect for your morning coffee', 15.99, 19.99, 20.00, 1, 2, 'ceramic-mug.jpg', 50, TRUE),
('Vintage Silver Necklace', 'Elegant vintage silver necklace with intricate details', 45.00, 45.00, 0.00, 2, 2, 'silver-necklace.jpg', 10, TRUE),
('Macrame Wall Hanging', 'Bohemian style macrame wall decoration', 35.00, 40.00, 12.50, 3, 2, 'macrame-wall.jpg', 25, TRUE),
('Personalized T-Shirt', 'Custom embroidered t-shirt with your name', 25.00, 30.00, 16.67, 4, 2, 'personalized-tshirt.jpg', 100, FALSE),
('Digital Planner Template', 'Beautiful printable planner pages', 8.99, 12.99, 30.79, 5, 2, 'digital-planner.jpg', 999, TRUE),
('Crochet Starter Kit', 'Complete kit for beginners to start crocheting', 29.99, 35.00, 14.31, 6, 2, 'crochet-kit.jpg', 30, FALSE),
('Vintage Camera', 'Classic vintage camera in excellent condition', 120.00, 150.00, 20.00, 7, 2, 'vintage-camera.jpg', 5, TRUE),
('Wedding Invitation Set', 'Elegant wedding invitations with matching RSVP cards', 45.00, 55.00, 18.18, 8, 2, 'wedding-invitations.jpg', 20, FALSE),
('Wooden Puzzle Set', 'Educational wooden puzzles for children', 22.00, 25.00, 12.00, 9, 2, 'wooden-puzzle.jpg', 40, FALSE),
('Abstract Art Print', 'Modern abstract art print on high-quality paper', 18.00, 22.00, 18.18, 10, 2, 'abstract-print.jpg', 15, TRUE);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_products_category ON products(category_id);
CREATE INDEX IF NOT EXISTS idx_products_seller ON products(seller_id);
CREATE INDEX IF NOT EXISTS idx_products_featured ON products(featured);
CREATE INDEX IF NOT EXISTS idx_products_status ON products(status);
CREATE INDEX IF NOT EXISTS idx_cart_user ON cart(user_id);
CREATE INDEX IF NOT EXISTS idx_orders_user ON orders(user_id);
CREATE INDEX IF NOT EXISTS idx_orders_status ON orders(status);
CREATE INDEX IF NOT EXISTS idx_wishlist_user ON wishlist(user_id);
CREATE INDEX IF NOT EXISTS idx_reviews_product ON reviews(product_id); 