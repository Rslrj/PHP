CREATE DATABASE IF NOT EXISTS loja_virtual;
USE loja_virtual;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Inserir alguns produtos de exemplo
INSERT INTO products (name, description, price, image, is_featured) VALUES
('Smartphone XYZ', 'Smartphone de última geração com câmera 108MP.', 2999.90, 'smartphone.jpg', TRUE),
('Notebook Pro', 'Notebook potente para desenvolvimento e jogos.', 5499.00, 'notebook.jpg', TRUE),
('Fone Bluetooth', 'Fone de ouvido com cancelamento de ruído.', 399.50, 'fone.jpg', FALSE),
('Smartwatch Fit', 'Relógio inteligente com monitoramento cardíaco.', 249.90, 'smartwatch.jpg', FALSE),
('Mouse Gamer', 'Mouse com DPI ajustável e RGB.', 129.90, 'mouse.jpg', FALSE),
('Teclado Mecânico', 'Teclado mecânico switch Blue.', 259.00, 'teclado.jpg', FALSE),
('Monitor 24 polegadas', 'Monitor LED Full HD 75Hz.', 799.00, 'monitor.jpg', TRUE),
('Cadeira Gamer', 'Cadeira ergonômica com ajuste de altura.', 899.90, 'cadeira.jpg', FALSE),
('Webcam Full HD', 'Webcam 1080p com microfone integrado.', 199.90, 'webcam.jpg', FALSE),
('Microfone Condensador', 'Microfone de alta qualidade para podcasts.', 349.00, 'microfone.jpg', FALSE);

-- Inserir usuário admin padrão
INSERT INTO users (name, email, password, role) VALUES
('Administrador', 'admin@loja.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'); -- Senha: password
