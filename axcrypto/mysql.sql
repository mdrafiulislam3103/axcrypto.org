CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    google_id VARCHAR(100) DEFAULT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    wallet_balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE sellers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,                -- if user becomes seller
    phone VARCHAR(20) UNIQUE NOT NULL,
    methods TEXT NOT NULL,                    -- JSON or comma separated
    verified BOOLEAN DEFAULT FALSE,
    contract_number VARCHAR(20) DEFAULT '01865467486',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE buy_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    seller_phone VARCHAR(20) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    usd_amount DECIMAL(10,2) NOT NULL,
    bdt_amount DECIMAL(10,2) NOT NULL,
    reference_number VARCHAR(100),
    transaction_id VARCHAR(100),
    screenshot_path VARCHAR(255),
    status ENUM('pending','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE seller_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    nid_path VARCHAR(255),
    passport_path VARCHAR(255),
    cheque_path VARCHAR(255),
    reference_number VARCHAR(100),
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin (password: admin123)
INSERT INTO users (fullname, email, password, role) VALUES 
('Admin', 'admin@axcrypto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert three demo sellers
INSERT INTO sellers (phone, methods, verified) VALUES
('01917142350', 'Bkash,Nagad', 1),
('01306755110', 'Rocket', 1),
('01865467486', 'Nagad,Upay,Rocket', 1);