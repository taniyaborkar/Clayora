-- ============================================================
--  CLAYORA – Full Database Schema
-- ============================================================
CREATE DATABASE IF NOT EXISTS clayora DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clayora;

-- ─────────────────────────────────────────
--  SETTINGS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO settings (setting_key, setting_value) VALUES
  ('site_name', 'Clayora'),
  ('site_logo', 'assets/img/logo.png'),
  ('footer_text', '© 2025 Clayora. All rights reserved.'),
  ('currency', 'INR'),
  ('currency_symbol', '₹'),
  ('gst_percent', '18'),
  ('vat_percent', '0'),
  ('payment_gateway', 'razorpay'),
  ('razorpay_key_id', ''),
  ('razorpay_key_secret', ''),
  ('stripe_publishable_key', ''),
  ('stripe_secret_key', ''),
  ('paypal_client_id', ''),
  ('paypal_client_secret', ''),
  ('smtp_host', ''),
  ('smtp_port', '587'),
  ('smtp_user', ''),
  ('smtp_pass', ''),
  ('smtp_from_email', 'noreply@clayora.com'),
  ('smtp_from_name', 'Clayora');

-- ─────────────────────────────────────────
--  USERS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('customer','editor','super_admin') DEFAULT 'customer',
  avatar VARCHAR(255) DEFAULT NULL,
  is_blocked TINYINT(1) DEFAULT 0,
  reset_token VARCHAR(100) DEFAULT NULL,
  reset_token_expiry DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default super admin (password: Admin@123)
INSERT INTO users (name, email, password, role) VALUES
  ('Super Admin', 'admin@clayora.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- ─────────────────────────────────────────
--  CATEGORIES
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, slug, description) VALUES
  ('Pots & Planters', 'pots-planters', 'Handcrafted pots and planters for every space'),
  ('Vases & Décor', 'vases-decor', 'Elegant ceramic vases and decorative pieces'),
  ('Tableware', 'tableware', 'Artisan mugs, bowls, and plates'),
  ('Wall Art', 'wall-art', 'Unique ceramic wall hangings and art pieces'),
  ('Gift Sets', 'gift-sets', 'Curated ceramic gift collections');

-- ─────────────────────────────────────────
--  PRODUCTS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  sale_price DECIMAL(10,2) DEFAULT NULL,
  stock INT DEFAULT 0,
  sku VARCHAR(100) DEFAULT NULL,
  cover_image VARCHAR(255) DEFAULT NULL,
  digital_file VARCHAR(255) DEFAULT NULL,
  is_digital TINYINT(1) DEFAULT 0,
  status ENUM('active','inactive') DEFAULT 'active',
  featured TINYINT(1) DEFAULT 0,
  views INT DEFAULT 0,
  sales_count INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Sample products
INSERT INTO products (category_id, title, slug, description, price, sale_price, stock, cover_image, featured, status) VALUES
  (1, 'Terracotta Heritage Planter', 'terracotta-heritage-planter', 'A beautifully hand-thrown terracotta planter with a warm matte finish. Perfect for succulents, herbs, or trailing plants. Each piece is unique with natural variations that celebrate handcrafted artistry.', 2499.00, 1999.00, 25, 'assets/img/products/p1.jpg', 1, 'active'),
  (2, 'Studio Clay Bud Vase', 'studio-clay-bud-vase', 'Minimal, sculptural bud vase crafted from smooth stoneware clay. The soft curves and matte glaze make it a timeless accent piece for any shelf or table.', 1599.00, NULL, 30, 'assets/img/products/p2.jpg', 1, 'active'),
  (3, 'Artisan Mug Set – Dusk Edition', 'artisan-mug-set-dusk', 'Set of 2 handmade ceramic mugs with a warm dusty rose interior and cream exterior. Microwave and dishwasher safe. 300ml capacity.', 1899.00, 1499.00, 20, 'assets/img/products/p3.jpg', 1, 'active'),
  (4, 'Ceramic Moon Wall Plaque', 'ceramic-moon-wall-plaque', 'A serene crescent moon wall hanging crafted in textured cream stoneware. Subtle embossed floral details. Comes with a jute cord for hanging.', 2199.00, NULL, 15, 'assets/img/products/p4.jpg', 1, 'active'),
  (5, 'Clay & Calm Gift Box', 'clay-calm-gift-box', 'A curated gift set featuring a mini planter, a bud vase, and a pair of earthy mugs — all in matching clay tones. Gift-wrapped with a handwritten card option.', 3999.00, 3499.00, 10, 'assets/img/products/p5.jpg', 1, 'active'),
  (1, 'Sage Ripple Pot', 'sage-ripple-pot', 'Textured ripple-effect pot in soft sage green glaze. A striking statement piece that brings nature indoors. Available in three sizes.', 1799.00, NULL, 35, 'assets/img/products/p6.jpg', 0, 'active'),
  (2, 'Wabi-Sabi Tall Vase', 'wabi-sabi-tall-vase', 'Inspired by Japanese wabi-sabi philosophy, this asymmetric tall vase celebrates imperfection. Smoky grey glaze with visible throwing lines.', 3299.00, 2799.00, 12, 'assets/img/products/p7.jpg', 0, 'active'),
  (3, 'Espresso Bowl Set', 'espresso-bowl-set', 'Set of 4 petite ceramic bowls perfect for snacks, dips, or small plants. Hand-dipped in a warm terracotta glaze over a cream base.', 1299.00, NULL, 40, 'assets/img/products/p8.jpg', 0, 'active');

-- ─────────────────────────────────────────
--  PRODUCT IMAGES
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS product_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  sort_order INT DEFAULT 0,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ─────────────────────────────────────────
--  COUPONS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS coupons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  type ENUM('flat','percentage') DEFAULT 'percentage',
  value DECIMAL(10,2) NOT NULL,
  min_order DECIMAL(10,2) DEFAULT 0,
  max_uses INT DEFAULT NULL,
  used_count INT DEFAULT 0,
  expiry_date DATE DEFAULT NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO coupons (code, type, value, min_order, max_uses, expiry_date) VALUES
  ('WELCOME10', 'percentage', 10, 500, 100, '2026-12-31'),
  ('CLAY200', 'flat', 200, 1000, 50, '2026-06-30'),
  ('FESTIVE20', 'percentage', 20, 1500, 30, '2026-03-31');

-- ─────────────────────────────────────────
--  CART
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  session_id VARCHAR(100) DEFAULT NULL,
  product_id INT NOT NULL,
  quantity INT DEFAULT 1,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ─────────────────────────────────────────
--  ORDERS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(50) NOT NULL UNIQUE,
  user_id INT,
  coupon_id INT DEFAULT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  discount_amount DECIMAL(10,2) DEFAULT 0,
  tax_amount DECIMAL(10,2) DEFAULT 0,
  total DECIMAL(10,2) NOT NULL,
  currency VARCHAR(10) DEFAULT 'INR',
  payment_gateway VARCHAR(50) DEFAULT NULL,
  payment_id VARCHAR(200) DEFAULT NULL,
  payment_status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
  order_status ENUM('pending','processing','completed','cancelled','refunded') DEFAULT 'pending',
  billing_name VARCHAR(100),
  billing_email VARCHAR(150),
  billing_phone VARCHAR(20),
  billing_address TEXT,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE SET NULL
);

-- ─────────────────────────────────────────
--  ORDER ITEMS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT,
  title VARCHAR(200),
  price DECIMAL(10,2) NOT NULL,
  quantity INT DEFAULT 1,
  download_token VARCHAR(100) DEFAULT NULL,
  download_count INT DEFAULT 0,
  download_expiry DATETIME DEFAULT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- ─────────────────────────────────────────
--  SUPPORT TICKETS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  name VARCHAR(100),
  email VARCHAR(150),
  subject VARCHAR(200),
  message TEXT,
  status ENUM('open','in_progress','closed') DEFAULT 'open',
  admin_reply TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  replied_at DATETIME DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ─────────────────────────────────────────
--  FAQS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS faqs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question TEXT NOT NULL,
  answer TEXT NOT NULL,
  sort_order INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1
);

INSERT INTO faqs (question, answer, sort_order) VALUES
  ('What materials are used in Clayora products?', 'All our pieces are handcrafted from high-quality stoneware clay, terracotta, and earthenware. We use food-safe, lead-free glazes for all tableware.', 1),
  ('Are the products handmade?', 'Yes! Every Clayora piece is individually hand-thrown or hand-built by our studio artisans. Slight variations in colour and form are a natural part of the handmade process.', 2),
  ('Do you offer gift wrapping?', 'Absolutely. Our Gift Sets come beautifully packaged. You can also request gift wrapping for any order at checkout for a small fee.', 3),
  ('How do I download my digital products?', 'After your payment is confirmed, you will receive an email with a secure download link. You can also access all your purchases from your Account → Orders page.', 4),
  ('What is your return policy?', 'We accept returns within 7 days of delivery for undamaged items. Digital products are non-refundable once downloaded. Please contact us for return assistance.', 5),
  ('How long does shipping take?', 'Standard shipping takes 5–7 business days within India. Express shipping (2–3 days) is available at checkout for select locations.', 6),
  ('Can I track my order?', 'Yes! Once your order is dispatched you will receive a tracking ID via email. You can also track your order from your Orders page.', 7),
  ('Do you ship internationally?', 'We currently ship within India. International shipping is coming soon. Join our newsletter to be notified when it launches.', 8);

-- ─────────────────────────────────────────
--  TESTIMONIALS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  location VARCHAR(100),
  rating TINYINT DEFAULT 5,
  message TEXT,
  avatar VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO testimonials (name, location, rating, message) VALUES
  ('Priya Sharma', 'Mumbai', 5, 'The terracotta planter I ordered is absolutely stunning. The craftsmanship is so detailed and it looks exactly like the photos. Clayora has become my go-to for home décor gifts!'),
  ('Aditya Rao', 'Bangalore', 5, 'I bought the Dusk Mug Set for my wife and she was blown away. The quality, packaging, and the personal card made it feel so special. Will definitely order again.'),
  ('Meera Nair', 'Delhi', 5, 'As an interior designer, I recommend Clayora to all my clients. The pieces are timeless, beautifully made, and the vintage aesthetic is unlike anything else in the market.'),
  ('Riya Joshi', 'Pune', 4, 'Gorgeous products and fast shipping. The sage ripple pot looks amazing on my windowsill. Slightly exceeded my budget but absolutely worth every rupee.'),
  ('Kavitha Reddy', 'Chennai', 5, 'The Clay & Calm Gift Box was perfect for my mother''s birthday. She was in tears — in the best way! The presentation and quality are simply exceptional.');
