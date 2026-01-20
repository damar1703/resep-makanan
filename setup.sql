-- Create database
CREATE DATABASE IF NOT EXISTS resep_makanan;

-- Use the database
USE resep_makanan;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL
);

-- Create recipes table
CREATE TABLE IF NOT EXISTS recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(255),
    ingredients TEXT,
    instructions TEXT
);

-- Insert sample users
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$R5CUbOOHwMSyxbPu5k6QTuJjoLoDQK3D9zJNR2Ru3aIE41cN6pOre', 'admin'),
('user1', '$2y$12$dYGh8MFUrbf7GfKTUQbuTuqLvSVJUbeeJ7lMeOZ4DT4j0.lnkkdo6', 'user'),
('user2', '$2y$12$sfVl19VUbecfgUBM62ZCcOfnCuKnc/KhQyBOS5pPUYUl1gHaaTr8O', 'user');

-- Insert sample recipes
INSERT INTO recipes (title, description, image_path, ingredients, instructions) VALUES
('Nasi Goreng', 'Nasi goreng adalah hidangan nasi yang digoreng dengan bumbu dan bahan tambahan.', 'images/nasi_goreng.jpg', 'Nasi putih, Telur, Bawang merah, Bawang putih, Cabai, Kecap manis, Garam, Minyak goreng.', '1. Panaskan minyak, tumis bawang merah dan bawang putih hingga harum. 2. Masukkan telur, aduk hingga matang. 3. Tambahkan nasi, aduk rata. 4. Tambahkan kecap, garam, dan cabai. 5. Aduk hingga merata dan siap disajikan.'),
('Ayam Bakar', 'Ayam bakar adalah ayam yang dibakar dengan bumbu rempah.', 'images/ayam_bakar.jpg', 'Ayam, Bawang merah, Bawang putih, Jahe, Kunyit, Kemiri, Garam, Minyak goreng.', '1. Haluskan bumbu. 2. Lumuri ayam dengan bumbu. 3. Diamkan 30 menit. 4. Bakar ayam hingga matang. 5. Sajikan dengan sambal.'),
('Sate Ayam', 'Sate ayam adalah daging ayam yang ditusuk dan dibakar.', 'images/sate_ayam.jpg', 'Daging ayam, Kacang tanah, Bawang merah, Bawang putih, Cabai, Kecap manis, Jeruk nipis.', '1. Tusuk daging ayam. 2. Bakar hingga matang. 3. Buat bumbu kacang dari kacang tanah yang dihaluskan. 4. Sajikan dengan lontong dan bumbu kacang.');
