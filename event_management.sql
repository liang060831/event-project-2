CREATE DATABASE IF NOT EXISTS event_management;
USE event_management;

-- =========================================
-- ADMINS TABLE
-- =========================================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(50) DEFAULT 'user',
    gmail VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE users ADD COLUMN status VARCHAR(20) DEFAULT 'active';


-- =========================================
-- EVENT CATEGORIES
-- =========================================
CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- EVENTS TABLE
-- =========================================
CREATE TABLE IF NOT EXISTS events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    short_description TEXT,
    full_description LONGTEXT,
    event_date DATE,
    event_time VARCHAR(50),
    location VARCHAR(255),
    price VARCHAR(100),
    cover_image VARCHAR(255),
    whatsapp_number VARCHAR(20),
    status ENUM('active','inactive') DEFAULT 'active',
    featured ENUM('yes','no') DEFAULT 'no',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON DELETE SET NULL
);

-- =========================================
-- EVENT GALLERY IMAGES
-- =========================================
CREATE TABLE IF NOT EXISTS event_images (
    image_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id)
        REFERENCES events(event_id)
        ON DELETE CASCADE
);

-- =========================================
-- PAST EVENTS
-- =========================================
CREATE TABLE IF NOT EXISTS past_events (
    past_event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    event_date DATE,
    cover_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- PAST EVENT GALLERY
-- =========================================
CREATE TABLE IF NOT EXISTS past_event_images (
    image_id INT AUTO_INCREMENT PRIMARY KEY,
    past_event_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (past_event_id)
        REFERENCES past_events(past_event_id)
        ON DELETE CASCADE
);

-- =========================================
-- CONTACT / ENQUIRIES
-- =========================================
CREATE TABLE IF NOT EXISTS enquiries (
    enquiry_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT,
    customer_name VARCHAR(255),
    customer_phone VARCHAR(50),
    customer_email VARCHAR(255),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id)
        REFERENCES events(event_id)
        ON DELETE SET NULL
);

-- =========================================
-- WEBSITE SETTINGS
-- =========================================
CREATE TABLE IF NOT EXISTS settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255),
    company_email VARCHAR(255),
    company_phone VARCHAR(50),
    company_address TEXT,
    company_logo VARCHAR(255),
    facebook_link VARCHAR(255),
    instagram_link VARCHAR(255),
    tiktok_link VARCHAR(255),
    whatsapp_number VARCHAR(20),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =========================================
-- STARTER DATA
-- =========================================
-- Admin accounts are managed in the users table with password_hash() values.
-- Do not seed plain-text admin passwords here.

INSERT IGNORE INTO categories (category_name, slug)
VALUES
    ('Wedding Events', 'wedding-events'),
    ('Corporate Events', 'corporate-events'),
    ('Concerts', 'concerts'),
    ('Roadshows', 'roadshows');

INSERT INTO settings (
    company_name,
    company_email,
    company_phone,
    company_address,
    whatsapp_number
)
SELECT
    'Titan Event',
    'info@example.com',
    '60123456789',
    'Johor Bahru, Malaysia',
    '60123456789'
WHERE NOT EXISTS (SELECT 1 FROM settings);

INSERT IGNORE INTO events (
    category_id,
    title,
    slug,
    short_description,
    full_description,
    event_date,
    event_time,
    location,
    price,
    cover_image,
    whatsapp_number,
    featured
)
VALUES (
    (SELECT category_id FROM categories WHERE slug = 'wedding-events' LIMIT 1),
    'Luxury Wedding Decoration',
    'luxury-wedding-decoration',
    'Premium wedding decoration setup with elegant stage, floral styling, and guest area design.',
    'Make your wedding day feel polished and memorable with a complete decoration setup. This package can include stage styling, floral arrangements, entrance design, guest table decoration, and photo area setup.',
    '2026-08-20',
    '7:00 PM',
    'Johor Bahru',
    'Contact for price',
    '',
    '60123456789',
    'yes'
);

