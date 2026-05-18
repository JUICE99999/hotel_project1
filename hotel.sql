-- =============================================
--  HOTEL DATABASE SCHEMA
-- =============================================

CREATE DATABASE IF NOT EXISTS hotel_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_db;

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Visitors (clients) table
CREATE TABLE IF NOT EXISTS visitors (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    phone       VARCHAR(20),
    password    VARCHAR(255) NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Rooms table
CREATE TABLE IF NOT EXISTS rooms (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    number      VARCHAR(10) NOT NULL UNIQUE,
    type        ENUM('single','double','suite') NOT NULL DEFAULT 'single',
    price       DECIMAL(10,2) NOT NULL,
    status      ENUM('available','reserved','maintenance') NOT NULL DEFAULT 'available',
    description TEXT,
    image       VARCHAR(255) DEFAULT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Services table
CREATE TABLE IF NOT EXISTS services (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description TEXT,
    price       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image       VARCHAR(255) DEFAULT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Reservations table
CREATE TABLE IF NOT EXISTS reservations (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id    INT NOT NULL,
    room_id       INT NOT NULL,
    check_in      DATE NOT NULL,
    check_out     DATE NOT NULL,
    total_price   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status        ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (visitor_id) REFERENCES visitors(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id)    REFERENCES rooms(id)    ON DELETE CASCADE
);

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id  INT NOT NULL,
    amount          DECIMAL(10,2) NOT NULL,
    method          ENUM('cash','card','online') NOT NULL DEFAULT 'cash',
    paid_at         DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE
);

-- =============================================
--  SAMPLE DATA
-- =============================================

-- If upgrading an existing database, run these:
-- ALTER TABLE rooms ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT NULL;
-- ALTER TABLE services ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT NULL;

-- Default admin (password: admin123)
INSERT INTO admins (name, email, password) VALUES
('Admin', 'admin@hotel.com', 'admin123');

-- Sample rooms
INSERT INTO rooms (number, type, price, status, description) VALUES
('101', 'single', 50.00, 'available', 'Comfortable single room with sea view'),
('102', 'double', 90.00, 'available', 'Spacious double room with balcony'),
('201', 'suite',  200.00, 'available', 'Luxury suite with living area'),
('202', 'single', 50.00, 'maintenance', 'Under renovation'),
('301', 'double', 95.00, 'available', 'Double room on the top floor');

-- Sample services
INSERT INTO services (name, description, price) VALUES
('Breakfast',   'Full buffet breakfast included', 15.00),
('Airport Taxi','Round-trip airport transfer',    30.00),
('Spa Access',  'Full-day spa and pool access',   25.00),
('Laundry',     'Same-day laundry service',        10.00);