-- WPoets Full Stack Test Database Schema
-- Run this SQL in your MySQL database

CREATE DATABASE IF NOT EXISTS wpoets_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE wpoets_test;

-- Categories (tabs in column 1)
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(100) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Slides (each tab has multiple slides)
CREATE TABLE IF NOT EXISTS slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    image_url VARCHAR(500) NOT NULL,
    thumbnail_url VARCHAR(500) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Sample Data
INSERT INTO categories (name, icon, sort_order) VALUES
('Nature', 'leaf', 1),
('Architecture', 'building', 2),
('Technology', 'cpu', 3),
('Travel', 'globe', 4);

INSERT INTO slides (category_id, title, description, image_url, thumbnail_url, sort_order) VALUES
-- Nature slides
(1, 'Mountain Sunrise', 'Breathtaking view of sunrise over misty mountains with golden rays piercing through clouds.', 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80', 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&q=80', 1),
(1, 'Forest Path', 'A serene winding path through an ancient forest canopy, dappled with morning light.', 'https://images.unsplash.com/photo-1448375240586-882707db888b?w=800&q=80', 'https://images.unsplash.com/photo-1448375240586-882707db888b?w=400&q=80', 2),
(1, 'Ocean Waves', 'Powerful ocean waves crashing against rugged coastal rocks at sunset.', 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?w=800&q=80', 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?w=400&q=80', 3),
(1, 'Desert Dunes', 'Vast rolling sand dunes under a dramatic sky, carved by ancient winds.', 'https://images.unsplash.com/photo-1509316785289-025f5b846b35?w=800&q=80', 'https://images.unsplash.com/photo-1509316785289-025f5b846b35?w=400&q=80', 4),
-- Architecture slides
(2, 'Modern Glass Tower', 'Soaring glass skyscraper reflecting the city skyline in its mirrored facade.', 'https://images.unsplash.com/photo-1486325212027-8081e485255e?w=800&q=80', 'https://images.unsplash.com/photo-1486325212027-8081e485255e?w=400&q=80', 1),
(2, 'Ancient Colosseum', 'The iconic Roman Colosseum standing proud against a vivid blue sky.', 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&q=80', 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=400&q=80', 2),
(2, 'Minimalist Interior', 'Clean lines and warm materials define this stunning minimalist living space.', 'https://images.unsplash.com/photo-1567016376408-0226e4d0c1ea?w=800&q=80', 'https://images.unsplash.com/photo-1567016376408-0226e4d0c1ea?w=400&q=80', 3),
-- Technology slides
(3, 'Circuit Board', 'Macro photography of intricate circuit board pathways glowing with electric blue light.', 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&q=80', 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400&q=80', 1),
(3, 'Server Room', 'Rows of servers in a data center with dramatic blue lighting and cooling systems.', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=400&q=80', 2),
(3, 'Code on Screen', 'Developer workspace with multiple monitors displaying cascading lines of colorful code.', 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&q=80', 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&q=80', 3),
-- Travel slides
(4, 'Tokyo at Night', 'Neon-lit streets of Tokyo reflecting on rain-soaked pavements in the busy Shinjuku district.', 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800&q=80', 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=400&q=80', 1),
(4, 'Santorini Blue Domes', 'Iconic white and blue domes of Santorini overlooking the sparkling Aegean Sea.', 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=800&q=80', 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=400&q=80', 2),
(4, 'Machu Picchu', 'Ancient Incan citadel of Machu Picchu shrouded in early morning mist.', 'https://images.unsplash.com/photo-1526392060635-9d6019884377?w=800&q=80', 'https://images.unsplash.com/photo-1526392060635-9d6019884377?w=400&q=80', 3);
