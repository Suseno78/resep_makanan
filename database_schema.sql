-- Database Schema for Kominfo Culinary Website
-- Create database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS database_schema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE database_schema;

-- Table: recipes
CREATE TABLE IF NOT EXISTS recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    ingredients TEXT NOT NULL,
    steps TEXT NOT NULL,
    category VARCHAR(100),
    image_url VARCHAR(255),
    prep_time INT,
    cook_time INT,
    servings INT,
    difficulty ENUM('Mudah', 'Sedang', 'Sulit') DEFAULT 'Sedang',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: reviews
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipe_id INT,
    user_name VARCHAR(100) NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
    INDEX idx_recipe (recipe_id),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: forum_posts
CREATE TABLE IF NOT EXISTS forum_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(100),
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_author (author)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: forum_replies
CREATE TABLE IF NOT EXISTS forum_replies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES forum_posts(id) ON DELETE CASCADE,
    INDEX idx_post (post_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: tips
CREATE TABLE IF NOT EXISTS tips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    category VARCHAR(100),
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: contact_messages
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample recipes
INSERT INTO recipes (name, slug, description, ingredients, steps, category, image_url, prep_time, cook_time, servings, difficulty) VALUES
('Rendang Daging', 'rendang', 'Resep rendang daging yang lezat dan mudah dibuat dengan bumbu rempah yang kaya.', 
'500g daging sapi\n2 batang serai, memarkan\n5 lembar daun jeruk\n1 liter santan\n2 sendok makan minyak goreng\nRempah-rempah (bawang merah, bawang putih, cabai, jahe, kunyit)\n1 sendok teh garam\n1 sendok teh merica', 
'1. Haluskan semua bumbu rempah.\n2. Panaskan minyak, tumis bumbu halus hingga harum.\n3. Masukkan daging, aduk hingga daging berubah warna.\n4. Tambahkan santan, serai, dan daun jeruk. Masak hingga daging empuk.\n5. Masak dengan api kecil hingga kuah mengental.\n6. Sajikan dengan nasi hangat.', 
'Masakan Utama', 'img/rd.jpg', 30, 120, 4, 'Sedang'),

('Sate Ayam', 'sate', 'Sate ayam dengan bumbu kacang yang gurih dan lezat.', 
'500g daging ayam, potong dadu\n2 sendok makan kecap manis\n1 sendok makan minyak goreng\n1 sendok teh garam\n1 sendok teh merica\nTusuk sate\n1 sendok teh bawang putih, haluskan', 
'1. Campurkan daging ayam dengan kecap manis, minyak goreng, garam, dan merica.\n2. Diamkan selama 30 menit agar bumbu meresap.\n3. Tusuk daging ayam ke tusuk sate.\n4. Panggang di atas bara api hingga matang.\n5. Sajikan dengan bumbu kacang.', 
'Masakan Utama', 'img/sa.jpg', 40, 20, 4, 'Mudah'),

('Nasi Goreng', 'nasi', 'Nasi goreng spesial dengan berbagai bahan yang lezat.', 
'2 piring nasi putih\n2 butir telur\n100g ayam, potong dadu\n2 sendok makan kecap manis\n1 sendok teh garam\nMinyak untuk menumis\n1 sendok teh merica', 
'1. Panaskan minyak, tumis ayam hingga matang.\n2. Masukkan telur, orak-arik hingga matang.\n3. Tambahkan nasi, kecap manis, dan garam. Aduk rata.\n4. Masak hingga semua bahan tercampur rata dan nasi panas.\n5. Sajikan hangat.', 
'Masakan Utama', 'img/ng.jpg', 15, 15, 2, 'Mudah'),

('Gado-Gado', 'gado-gado', 'Salad sayuran dengan bumbu kacang yang segar dan sehat.', 
'200g sayuran segar (kacang panjang, kol, tauge)\n2 butir telur rebus\n200g tahu, goreng\n200g tempe, goreng\n200ml bumbu kacang\n1 sendok teh garam', 
'1. Rebus sayuran hingga matang, tiriskan.\n2. Susun sayuran, tahu, tempe, dan telur di piring.\n3. Siram dengan bumbu kacang.\n4. Sajikan dengan kerupuk.', 
'Salad', 'img/gg.jpg', 20, 10, 3, 'Mudah');

-- Insert sample tips
INSERT INTO tips (title, content, category, icon) VALUES
('Persiapkan Semua Bahan', 'Sebelum mulai memasak, siapkan semua bahan agar proses memasak lebih lancar.', 'Persiapan', 'fa-list-check'),
('Gunakan Bahan Segar', 'Selalu gunakan bahan-bahan segar untuk mendapatkan rasa terbaik dalam masakan Anda.', 'Bahan', 'fa-leaf'),
('Perhatikan Waktu Memasak', 'Setiap bahan memiliki waktu memasak yang berbeda. Pastikan untuk memperhatikan waktu agar tidak overcooked.', 'Teknik', 'fa-clock'),
('Rasa adalah Kunci', 'Selalu cicipi masakan Anda saat memasak untuk menyesuaikan rasa sesuai selera.', 'Teknik', 'fa-utensils'),
('Jaga Kebersihan Dapur', 'Selalu jaga kebersihan dapur saat memasak untuk mencegah kontaminasi makanan.', 'Kebersihan', 'fa-broom');

-- Insert sample forum posts
INSERT INTO forum_posts (title, content, author, category) VALUES
('Tips Membuat Rendang yang Empuk', 'Bagaimana cara membuat rendang agar dagingnya empuk dan bumbu meresap sempurna?', 'Budi Santoso', 'Tips Memasak'),
('Resep Sambal Favorit Kalian', 'Mau share resep sambal favorit kalian dong! Yang pedas dan enak.', 'Siti Aminah', 'Resep'),
('Rekomendasi Bumbu Instant', 'Ada yang punya rekomendasi bumbu instant yang enak untuk masakan sehari-hari?', 'Ahmad Rizki', 'Diskusi Umum');

-- Insert sample reviews
INSERT INTO reviews (recipe_id, user_name, rating, comment) VALUES
(1, 'Ani', 5, 'Resep rendang ini sangat mudah diikuti dan rasanya luar biasa!'),
(2, 'Budi', 4, 'Sate ayamnya enak, tapi bumbu kacangnya kurang manis menurut saya.'),
(3, 'Citra', 5, 'Nasi goreng ini menjadi favorit keluarga saya!'),
(4, 'Dewi', 5, 'Gado-gado yang segar dan sehat, cocok untuk diet!');
