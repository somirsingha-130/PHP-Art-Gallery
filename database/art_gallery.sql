-- Art Gallery Management System - Database Schema

CREATE DATABASE IF NOT EXISTS art_gallery;
USE art_gallery;

-- Drop tables in reverse order of dependencies
DROP TABLE IF EXISTS Purchase;
DROP TABLE IF EXISTS Artwork_Views;
DROP TABLE IF EXISTS Wishlist;
DROP TABLE IF EXISTS Artwork;
DROP TABLE IF EXISTS Classification;
DROP TABLE IF EXISTS Artist;
DROP TABLE IF EXISTS Users;
DROP TABLE IF EXISTS Admin;

-- 1. Admin Table for Authentication
CREATE TABLE Admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO Admin (username, password) VALUES ('admin', '$2y$10$h2x1XSq9.O5CJhnpXs9dK.M5evhXOYbApIijktp2f1vIh9XF0O3ra');

-- 2. Users Table
CREATE TABLE Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Artist Table
CREATE TABLE Artist (
    artist_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    birthplace VARCHAR(100),
    age INT,
    style_of_art VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Classification Table
CREATE TABLE Classification (
    classification_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Artwork Table
CREATE TABLE Artwork (
    artwork_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL UNIQUE,
    year_created INT,
    type_of_art VARCHAR(50),
    price DECIMAL(10, 2) NOT NULL,
    artist_id INT,
    classification_id INT,
    image_path VARCHAR(255) DEFAULT 'assets/img/default-art.jpg',
    description TEXT,
    availability ENUM('Available', 'Sold', 'Reserved') DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (artist_id) REFERENCES Artist(artist_id) ON DELETE SET NULL,
    FOREIGN KEY (classification_id) REFERENCES Classification(classification_id) ON DELETE SET NULL
);

-- 6. Wishlist Table
CREATE TABLE Wishlist (
    wishlist_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    artwork_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (artwork_id) REFERENCES Artwork(artwork_id) ON DELETE CASCADE
);

-- 7. Artwork Views Table
CREATE TABLE Artwork_Views (
    view_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    artwork_id INT NOT NULL,
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (artwork_id) REFERENCES Artwork(artwork_id) ON DELETE CASCADE
);

-- 8. Purchase Table
CREATE TABLE Purchase (
    purchase_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    artwork_id INT,
    purchase_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    amount DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Completed', 'Cancelled') DEFAULT 'Completed',
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (artwork_id) REFERENCES Artwork(artwork_id) ON DELETE CASCADE
);

-- Sample Data
INSERT INTO Artist (name, birthplace, age, style_of_art) VALUES
('Leonardo da Vinci', 'Vinci, Italy', 67, 'High Renaissance'),
('Vincent van Gogh', 'Zundert, Netherlands', 37, 'Post-Impressionism'),
('Pablo Picasso', 'Malaga, Spain', 91, 'Cubism');

INSERT INTO Classification (category_name) VALUES ('Painting'), ('Sculpture'), ('Digital Art');

INSERT INTO Artwork (title, year_created, type_of_art, price, artist_id, classification_id, description, image_path) VALUES
('Mona Lisa', 1503, 'Oil on poplar panel', 850000000.00, 1, 1, 'A portrait of Lisa Gherardini, wife of Francesco del Giocondo.', 'assets/img/mona_lisa.jpg'),
('The Starry Night', 1889, 'Oil on canvas', 100000000.00, 2, 1, 'Depicts the view from the east-facing window of his asylum room at Saint-Rémy-de-Provence.', 'assets/img/starry_night.jpg'),
('Guernica', 1937, 'Oil on canvas', 200000000.00, 3, 1, 'A large oil painting on canvas by Spanish artist Pablo Picasso.', 'assets/img/guernica.jpg');

INSERT INTO Users (name, email, password, phone, address) VALUES
('Test User', 'user@example.com', '$2y$10$h2x1XSq9.O5CJhnpXs9dK.M5evhXOYbApIijktp2f1vIh9XF0O3ra', '1234567890', '123 User St, City');
