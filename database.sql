-- Create Database
CREATE DATABASE IF NOT EXISTS motorcycle_services;
USE motorcycle_services;

-- Bookings Table
CREATE TABLE IF NOT EXISTS bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_name VARCHAR(255) NOT NULL,
    service_price DECIMAL(10, 2) NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    motorcycle_model VARCHAR(255) NOT NULL,
    booking_date DATE NOT NULL,
    notes TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (customer_email),
    INDEX (booking_date),
    INDEX (status)
);

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message LONGTEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (email),
    INDEX (status),
    INDEX (created_at)
);

-- Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2),
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (name)
);

-- Insert Sample Services
INSERT INTO services (name, description, price, icon) VALUES
('Full Maintenance Package', 'Complete motorcycle maintenance including oil changes, filter replacements, brake inspection, and fluid checks.', 150, '🔧'),
('Custom Build & Modification', 'Transform your motorcycle with professional custom modifications and performance upgrades tailored to your vision.', 500, '🎨'),
('Repair & Restoration', 'Complete repair and restoration services for damaged or vintage motorcycles. Expert craftsmanship guaranteed.', 200, '🔨');

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (username)
);

-- Insert Default Admin (password: admin123)
INSERT INTO admin_users (username, password, email) VALUES
('admin', '$2y$10$YourHashedPasswordHere', 'admin@elitemotos.com');

-- Gallery Table
CREATE TABLE IF NOT EXISTS gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (created_at)
);

-- Insert Sample Gallery Images
INSERT INTO gallery (title, image_url, description) VALUES
('Custom Street Cruiser', 'https://images.unsplash.com/photo-1511884642898-4c92249e20b6?w=400&h=300&fit=crop', 'A stunning custom street cruiser with chrome details'),
('Sport Bike Restoration', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop', 'Complete restoration of a vintage sport bike'),
('Chopper Build', 'https://images.unsplash.com/photo-1580274455191-1c62238fa333?w=400&h=300&fit=crop', 'Custom built chopper with low rider design'),
('Engine Rebuild', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop', 'Professional engine rebuild and tuning'),
('Vintage Restoration', 'https://images.unsplash.com/photo-1511884642898-4c92249e20b6?w=400&h=300&fit=crop', 'Restored classic motorcycle to original condition'),
('Performance Upgrade', 'https://images.unsplash.com/photo-1580274455191-1c62238fa333?w=400&h=300&fit=crop', 'High-performance exhaust and suspension upgrade');