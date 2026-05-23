-- Movie Ticket Booking System
-- Run this file in MySQL to set up the database

CREATE DATABASE IF NOT EXISTS movie_booking;
USE movie_booking;

CREATE TABLE IF NOT EXISTS movies (
    movie_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    genre VARCHAR(50),
    duration INT,
    description TEXT
);

CREATE TABLE IF NOT EXISTS showtimes (
    show_id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT NOT NULL,
    show_date DATE NOT NULL,
    show_time TIME NOT NULL,
    hall VARCHAR(50) NOT NULL,
    total_seats INT DEFAULT 50,
    available_seats INT DEFAULT 50,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (movie_id) REFERENCES movies(movie_id)
);

CREATE TABLE IF NOT EXISTS bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    show_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(15),
    num_seats INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('confirmed', 'cancelled') DEFAULT 'confirmed',
    FOREIGN KEY (show_id) REFERENCES showtimes(show_id)
);

-- Sample Data
INSERT INTO movies (title, genre, duration, description) VALUES
('Avengers: Endgame', 'Action', 181, 'The Avengers assemble one final time to reverse Thanos and restore balance to the universe.'),
('Inception', 'Sci-Fi', 148, 'A skilled thief steals secrets from deep within the subconscious during a dream state.'),
('The Dark Knight', 'Action', 152, 'Batman faces the anarchic Joker as Gotham descends into chaos.'),
('Interstellar', 'Sci-Fi', 169, 'A team of astronauts travel through a wormhole near Saturn in search of a new home for humanity.'),
('Spider-Man: No Way Home', 'Action', 148, 'Spider-Man asks Doctor Strange for help, unleashing multiverse chaos.');

INSERT INTO showtimes (movie_id, show_date, show_time, hall, total_seats, available_seats, price) VALUES
(1, '2026-05-24', '10:00:00', 'Hall A', 50, 50, 150.00),
(1, '2026-05-24', '14:00:00', 'Hall B', 50, 45, 150.00),
(1, '2026-05-25', '18:00:00', 'Hall A', 50, 30, 180.00),
(2, '2026-05-24', '11:00:00', 'Hall C', 50, 50, 120.00),
(2, '2026-05-25', '15:00:00', 'Hall A', 50, 40, 120.00),
(3, '2026-05-24', '16:00:00', 'Hall B', 50, 50, 130.00),
(3, '2026-05-25', '20:00:00', 'Hall C', 50, 35, 160.00),
(4, '2026-05-24', '13:00:00', 'Hall A', 50, 50, 140.00),
(5, '2026-05-25', '17:00:00', 'Hall B', 50, 48, 170.00);
