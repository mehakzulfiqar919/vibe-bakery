-- ============================================================
-- VIBE BAKER — DATABASE SCHEMA
-- Import this file in phpMyAdmin (or via `mysql -u root -p < install.sql`)
-- to create the database and all required tables.
--
-- IMPORTANT: Customer orders are NEVER stored here — orders go
-- directly to WhatsApp from the browser. This database only
-- stores content the ADMIN manages (products, categories, etc.)
-- ============================================================

CREATE DATABASE IF NOT EXISTS vibe_baker
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE vibe_baker;

-- ------------------------------------------------------------
-- 1. ADMINS — login credentials for the admin panel
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) DEFAULT NULL,
  last_login DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- NOTE: This table starts EMPTY on purpose — no password is
-- hardcoded anywhere in this project. After importing this file,
-- run admin/create-password.php ONCE in your browser: it lets YOU
-- type your own username and password, hashes it securely, and
-- saves it here. That's the only account that will ever work —
-- nobody else can guess or generate a working login.

-- ------------------------------------------------------------
-- 2. CATEGORIES — product categories with custom ordering
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. PRODUCTS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  weights VARCHAR(255) DEFAULT NULL COMMENT 'Comma-separated weight/size options, e.g. "1 lb,2 lb,3 lb"',
  image VARCHAR(255) DEFAULT NULL,
  badge VARCHAR(50) DEFAULT NULL COMMENT 'e.g. Bestseller, New, Popular',
  stock_status ENUM('available','out_of_stock') NOT NULL DEFAULT 'available',
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. GALLERY
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS gallery (
  id INT AUTO_INCREMENT PRIMARY KEY,
  image VARCHAR(255) NOT NULL,
  caption VARCHAR(150) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. FAQS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS faqs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255) NOT NULL,
  answer TEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6. SETTINGS — single-row key/value style table for ALL
--    site-wide editable content (hero, about, contact, branding)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
  setting_key VARCHAR(100) PRIMARY KEY,
  setting_value TEXT
) ENGINE=InnoDB;

-- Seed default settings so the site works immediately after install
INSERT INTO settings (setting_key, setting_value) VALUES
  ('site_name', 'Vibe Baker'),
  ('logo', ''),
  ('favicon', ''),
  ('footer_text', 'Handcrafted cakes & desserts, baked fresh with love for every celebration.'),
  ('copyright_text', 'Vibe Baker. All rights reserved.'),

  ('hero_title', 'Cakes worth the celebration.'),
  ('hero_subtitle', 'Handcrafted birthday cakes, wedding centerpieces & everyday sweetness — made with real butter, real cream, and an unreasonable amount of care.'),
  ('hero_image', ''),
  ('hero_cta1_text', 'Order Now'),
  ('hero_cta1_link', '#products'),
  ('hero_cta2_text', 'View Menu'),
  ('hero_cta2_link', '#menu'),

  ('about_title', 'From one kitchen, to your celebrations.'),
  ('about_story', 'Vibe Baker began in a small home kitchen with one oven, one recipe book, and a stubborn belief that dessert should feel like a gift — not just food. Today, every cake is still mixed, filled, and finished by hand, exactly the way it was on day one.'),
  ('about_owner_name', ''),
  ('about_owner_image', ''),
  ('about_mission', 'Bake every order like it''s for our own family''s celebration.'),
  ('about_vision', 'Become the first name every household thinks of for life''s sweet moments.'),

  ('whatsapp_number', '923001234567'),
  ('phone_number', '+92 3XX XXXXXXX'),
  ('email', 'hello@vibebaker.com'),
  ('address', 'Gujranwala, Pakistan'),
  ('google_maps_link', ''),
  ('business_hours', 'Mon – Sun: 10:00 AM – 11:00 PM'),
  ('facebook_url', '#'),
  ('instagram_url', '#'),
  ('tiktok_url', '#')
ON DUPLICATE KEY UPDATE setting_key = setting_key;

-- ------------------------------------------------------------
-- 7. Seed starter categories (admin can edit/reorder later)
-- ------------------------------------------------------------
INSERT INTO categories (name, slug, sort_order) VALUES
  ('Birthday Cakes', 'birthday', 1),
  ('Wedding Cakes', 'wedding', 2),
  ('Customized Cakes', 'custom', 3),
  ('Cupcakes', 'cupcakes', 4),
  ('Brownies', 'brownies', 5),
  ('Donuts', 'donuts', 6),
  ('Cookies', 'cookies', 7),
  ('Pastries', 'pastries', 8)
ON DUPLICATE KEY UPDATE slug = slug;

-- ------------------------------------------------------------
-- 8. Seed a few starter FAQs
-- ------------------------------------------------------------
INSERT INTO faqs (question, answer, sort_order) VALUES
  ('How do I place an order?', 'Simply add items to your cart, fill in your delivery details at checkout, and hit "Send Order" — it opens WhatsApp with your full order ready to send to us.', 1),
  ('Do you make custom cakes?', 'Absolutely! Choose "Customized Cakes" from our menu, and describe your theme, colors, and message in the special instructions field at checkout.', 2),
  ('How many days in advance should I order?', 'We recommend 2-3 days for regular cakes and at least 5-7 days for wedding or fully customized designs.', 3),
  ('What payment methods do you accept?', 'We accept Cash on Delivery, JazzCash, and Easypaisa. Payment details are confirmed with you directly over WhatsApp.', 4);
