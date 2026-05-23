CREATE DATABASE IF NOT EXISTS hallel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hallel;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('designer','client','admin') NOT NULL DEFAULT 'client',
  bio TEXT NULL,
  profession_title VARCHAR(150) NULL,
  phone VARCHAR(30) NULL,
  bank_name VARCHAR(120) NULL,
  account_name VARCHAR(150) NULL,
  account_number VARCHAR(50) NULL,
  paystack_subaccount_code VARCHAR(100) NULL,
  social_links JSON NULL,
  avatar_url TEXT NULL,
  cover_image_url TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS works (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  designer_id INT UNSIGNED NOT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  category ENUM('architecture','graphic','motion','illustrator') NOT NULL,
  thumbnail_url TEXT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('draft','published','archived') NOT NULL DEFAULT 'published',
  allow_comments TINYINT(1) NOT NULL DEFAULT 1,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  views INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_works_designer FOREIGN KEY (designer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS comments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  work_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  guest_name VARCHAR(80) NULL,
  email VARCHAR(180) NULL,
  body TEXT NOT NULL,
  status ENUM('pending','approved','hidden') NOT NULL DEFAULT 'pending',
  designer_reply TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_comments_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE CASCADE,
  CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS jobs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_name VARCHAR(120) NOT NULL,
  client_email VARCHAR(180) NOT NULL,
  designer_id INT UNSIGNED NOT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  budget DECIMAL(10,2) DEFAULT 0,
  deadline DATE NULL,
  attachment_url TEXT NULL,
  status ENUM('pending','accepted','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_jobs_designer FOREIGN KEY (designer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS payouts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  designer_id INT UNSIGNED NOT NULL,
  amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  note VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payouts_designer FOREIGN KEY (designer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS likes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  work_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  ip_address VARCHAR(45) NOT NULL,
  viewer_token VARCHAR(80) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_user_like (work_id, user_id),
  UNIQUE KEY unique_guest_like (work_id, viewer_token),
  CONSTRAINT fk_likes_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE CASCADE,
  CONSTRAINT fk_likes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS work_views (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  work_id INT UNSIGNED NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  viewer_token VARCHAR(80) NOT NULL,
  view_date DATE NOT NULL,
  viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_work_daily_view (work_id, viewer_token, view_date),
  CONSTRAINT fk_work_views_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS profile_views (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  designer_id INT UNSIGNED NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  viewer_token VARCHAR(80) NOT NULL,
  view_date DATE NOT NULL,
  viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_profile_daily_view (designer_id, viewer_token, view_date),
  CONSTRAINT fk_profile_views_designer FOREIGN KEY (designer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  designer_id INT UNSIGNED NOT NULL,
  work_id INT UNSIGNED NULL,
  type VARCHAR(50) NOT NULL,
  message VARCHAR(255) NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notifications_designer FOREIGN KEY (designer_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS payments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(100) NOT NULL UNIQUE,
  work_id INT UNSIGNED NOT NULL,
  designer_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  customer_email VARCHAR(180) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  currency CHAR(3) NOT NULL DEFAULT 'NGN',
  gateway VARCHAR(50) NOT NULL DEFAULT 'paystack',
  gateway_transaction_id VARCHAR(100) NULL,
  gateway_status VARCHAR(50) NOT NULL DEFAULT 'initialized',
  status ENUM('pending','success','failed','abandoned') NOT NULL DEFAULT 'pending',
  platform_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
  designer_share DECIMAL(10,2) NOT NULL DEFAULT 0,
  metadata JSON NULL,
  paid_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payments_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE CASCADE,
  CONSTRAINT fk_payments_designer FOREIGN KEY (designer_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_payments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS purchases (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  payment_id INT UNSIGNED NOT NULL,
  work_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  customer_email VARCHAR(180) NOT NULL,
  reference VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_purchase_email_work (work_id, customer_email),
  UNIQUE KEY unique_purchase_user_work (work_id, user_id),
  CONSTRAINT fk_purchases_payment FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE,
  CONSTRAINT fk_purchases_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE CASCADE,
  CONSTRAINT fk_purchases_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);


CREATE TABLE IF NOT EXISTS services (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  views INT NOT NULL DEFAULT 0,
  delivery_time VARCHAR(100) NULL,
  concepts_count INT UNSIGNED NOT NULL DEFAULT 0,
  revisions_count INT UNSIGNED NOT NULL DEFAULT 0,
  about_service TEXT NOT NULL,
  offer_contents TEXT NOT NULL,
  why_choose_me TEXT NOT NULL,
  cover_media TEXT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS service_assets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  service_id INT UNSIGNED NOT NULL,
  file_url TEXT NOT NULL,
  file_type VARCHAR(20) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_service_assets_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);



CREATE TABLE IF NOT EXISTS service_likes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  service_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  ip_address VARCHAR(45) NOT NULL,
  viewer_token VARCHAR(80) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_service_like_user (service_id, user_id),
  UNIQUE KEY unique_service_like_viewer (service_id, viewer_token),
  CONSTRAINT fk_service_likes_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
  CONSTRAINT fk_service_likes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS service_comments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  service_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  guest_name VARCHAR(120) NULL,
  email VARCHAR(180) NULL,
  body TEXT NOT NULL,
  status ENUM('approved','hidden') NOT NULL DEFAULT 'approved',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_service_comments_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
  CONSTRAINT fk_service_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS service_views (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  service_id INT UNSIGNED NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  viewer_token VARCHAR(80) NOT NULL,
  view_date DATE NOT NULL,
  viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_service_daily_view (service_id, viewer_token, view_date),
  CONSTRAINT fk_service_views_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT NULL
);

INSERT INTO users (name, email, password_hash, role, bio, profession_title, phone, bank_name, account_name, account_number, social_links, avatar_url)
VALUES (
  "Hall-EL Omotayo",
  'kabash.hallel@outlook.com',
  '$2y$12$eRCRWsb2ZWIVlCY.8sEvqe2J8p8nSN/kP82/bh69Mzh.ujwo5s69.',
  'designer',
  'Graphic designer focused on polished brand visuals, clear storytelling, and premium presentation across digital and print touchpoints.',
  'Graphic Designer',
  '+234',
  'Bank Name',
  "Hall-EL Omotayo",
  '',
  JSON_OBJECT('instagram','https://www.instagram.com/thehall_elomotayo?igsh=MTJuY3k2Y2pscmM1eA==','behance','https://www.behance.net/hall-ELomotayo-T'),
  'assets/img/avatar-placeholder.svg'
)
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO users (name, email, password_hash, role, bio, profession_title, avatar_url)
VALUES (
  'Site Administrator',
  'admin@hallel.local',
  '$2y$12$eRCRWsb2ZWIVlCY.8sEvqe2J8p8nSN/kP82/bh69Mzh.ujwo5s69.',
  'admin',
  'Administrative access account for managing the platform privately.',
  'Administrator',
  'assets/img/avatar-placeholder.svg'
)
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO works (designer_id, title, description, category, thumbnail_url, price, status, is_featured, views)
SELECT id, 'Modern Residential Concept', 'A premium architectural concept with a clean visual presentation and image-led storytelling.', 'architecture', 'assets/img/placeholder-work.svg', 120000, 'published', 1, 248 FROM users WHERE email='kabash.hallel@outlook.com'
UNION ALL
SELECT id, 'Brand Campaign Visual', 'A bold identity and poster direction designed for digital campaigns and brand visibility.', 'graphic', 'assets/img/placeholder-work.svg', 85000, 'published', 0, 163 FROM users WHERE email='kabash.hallel@outlook.com'
UNION ALL
SELECT id, 'Motion Reel Teaser', 'A compact motion design teaser with polished transitions and strong color presence.', 'motion', 'assets/img/placeholder-work.svg', 95000, 'published', 0, 131 FROM users WHERE email='kabash.hallel@outlook.com';

INSERT INTO comments (work_id, guest_name, email, body, status, designer_reply)
SELECT w.id, 'Amaka', 'amaka@example.com', 'This looks very clean and modern. I love the presentation.', 'approved', 'Thank you so much. I appreciate your feedback.'
FROM works w ORDER BY w.id ASC LIMIT 1;

INSERT INTO payouts (designer_id, amount, note)
SELECT id, 250000, 'Completed brand and concept jobs' FROM users WHERE email='kabash.hallel@outlook.com';

INSERT INTO likes (work_id, user_id, ip_address, viewer_token)
SELECT w.id, NULL, '127.0.0.1', CONCAT('seed-like-', w.id) FROM works w;

INSERT INTO notifications (designer_id, work_id, type, message)
SELECT u.id, w.id, 'like', CONCAT('Your work “', w.title, '” received a new like.')
FROM users u INNER JOIN works w ON w.designer_id = u.id
WHERE u.email = 'kabash.hallel@outlook.com'
LIMIT 2;


INSERT INTO services (title, price, delivery_time, concepts_count, revisions_count, about_service, offer_contents, why_choose_me, cover_media, is_active, sort_order)
VALUES
('Brand Identity Design', 120000, '3 - 5 working days', 2, 3, 'A polished identity design service for brands that need a stronger visual presence and a cleaner public image.', 'Primary logo concepts, colour direction, typography guidance, and export-ready presentation files.', 'You get thoughtful visual direction, a clean presentation style, and a designer who focuses on clarity and premium delivery.', 'assets/img/placeholder-work.svg', 1, 1),
('Creative Social Media Design', 85000, '2 - 4 working days', 3, 3, 'A social media design offer built for campaigns, promotions, launches, and brand consistency.', 'Campaign visuals, feed/post concepts, story assets, and organised final export files.', 'The work is designed to feel bold, modern, and platform-ready while still reflecting your brand identity.', 'assets/img/placeholder-work.svg', 1, 2)
ON DUPLICATE KEY UPDATE title = title;

INSERT INTO settings (setting_key, setting_value) VALUES
('default_designer_id', '1'),
('platform_commission_pct', '10'),
('paystack_public_key', 'pk_test_replace_me'),
('paystack_secret_key', 'sk_test_replace_me'),
('paystack_webhook_secret', ''),
('payment_currency', 'NGN'),
('platform_bank_name', ''),
('platform_account_name', ''),
('platform_account_number', ''),
('standard_local_charge', '1.5% + ₦100 (waived below ₦2500, capped at ₦2000)'),
('standard_international_charge', '3.9% + ₦100')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);


ALTER TABLE users ADD COLUMN about_designer TEXT NULL AFTER bio, ADD COLUMN avatar_position VARCHAR(20) DEFAULT '50% 50%', ADD COLUMN cover_position VARCHAR(20) DEFAULT '50% 50%';

CREATE TABLE IF NOT EXISTS work_media (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  work_id INT UNSIGNED NOT NULL,
  file_url VARCHAR(255) NOT NULL,
  file_type VARCHAR(20) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_work_media_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE users ADD COLUMN avatar_zoom INT DEFAULT 100, ADD COLUMN cover_zoom INT DEFAULT 100;
