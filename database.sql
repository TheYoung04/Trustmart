CREATE DATABASE IF NOT EXISTS trustmart;
USE trustmart;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('buyer', 'seller', 'admin') NOT NULL,
    trust_score DECIMAL(5,2) DEFAULT 0.00,
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT NOT NULL,
    seller_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT NOT NULL UNIQUE,
    buyer_id INT NOT NULL,
    seller_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT NOT NULL,
    buyer_id INT NOT NULL,
    seller_id INT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('Open', 'Under Review', 'Resolved - Buyer', 'Resolved - Seller', 'Neutral') DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Dummy Data
-- passwords are all 'password123' (bcrypt hashed)
INSERT INTO users (student_id, name, email, password, role, trust_score, is_verified) VALUES
('DA240088', 'Aishah Nabilah', 'aishah@siswa.uthm.edu.my', '$2y$10$DZACi5CqxzF5M0ZozVytVOH46y22YL6dNVNFSQBeAgokoOwlHYKIm', 'buyer', 0.00, FALSE),
('DA210033', 'Hafiz Azri', 'hafiz@siswa.uthm.edu.my', '$2y$10$DZACi5CqxzF5M0ZozVytVOH46y22YL6dNVNFSQBeAgokoOwlHYKIm', 'buyer', 0.00, FALSE),
('DA200011', 'Ahmad Fauzi', 'ahmad@siswa.uthm.edu.my', '$2y$10$DZACi5CqxzF5M0ZozVytVOH46y22YL6dNVNFSQBeAgokoOwlHYKIm', 'seller', 61.00, TRUE),
('DI220041', 'Siti Hajar', 'siti@siswa.uthm.edu.my', '$2y$10$DZACi5CqxzF5M0ZozVytVOH46y22YL6dNVNFSQBeAgokoOwlHYKIm', 'seller', 85.00, TRUE),
('ADMIN01', 'Dr. Suziyanti', 'suziyanti@uthm.edu.my', '$2y$10$DZACi5CqxzF5M0ZozVytVOH46y22YL6dNVNFSQBeAgokoOwlHYKIm', 'admin', 0.00, FALSE);

INSERT INTO products (seller_id, name, description, price, stock, image_path) VALUES
(3, 'Laptop Dell Inspiron 15', 'Used laptop in good condition.', 1850.00, 1, 'images/laptop.png'),
(4, 'Baju Kolej Mawar', 'Size M, slightly used.', 25.00, 5, 'images/baju.png');

INSERT INTO transactions (buyer_id, seller_id, product_id, quantity, total_price, status) VALUES
(1, 3, 1, 1, 1850.00, 'Completed'),
(2, 4, 2, 1, 25.00, 'Completed');

INSERT INTO reviews (transaction_id, buyer_id, seller_id, rating, comment) VALUES
(2, 2, 4, 5, 'Great seller, item exactly as described!');

INSERT INTO complaints (transaction_id, buyer_id, seller_id, reason, status) VALUES
(1, 1, 3, 'Product not received after 7 days', 'Open');
