-- Bloom in Kindness (BIK) - skema MySQL / MariaDB
-- Impor lewat phpMyAdmin: buat database 'bik' lalu Import file ini.
CREATE DATABASE IF NOT EXISTS bik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bik;

DROP TABLE IF EXISTS report_donations, feedback, certificates, donation_receipts, donations, registrations, documentation, activities, users;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  role ENUM('volunteer','admin') NOT NULL DEFAULT 'volunteer',
  created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE activities (
  activity_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  `date` DATE NOT NULL,
  `time` TIME NOT NULL,
  location VARCHAR(150) NOT NULL,
  capacity INT NOT NULL,
  status ENUM('upcoming','ongoing','completed') NOT NULL DEFAULT 'upcoming'
) ENGINE=InnoDB;

CREATE TABLE documentation (
  documentation_id INT AUTO_INCREMENT PRIMARY KEY,
  activity_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  image VARCHAR(255) NULL,
  description TEXT NULL,
  FOREIGN KEY (activity_id) REFERENCES activities(activity_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE registrations (
  registration_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  activity_id INT NOT NULL,
  registration_date DATE NOT NULL,
  status ENUM('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
  attendance ENUM('present','absent') NULL,
  UNIQUE KEY uq_user_activity (user_id, activity_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (activity_id) REFERENCES activities(activity_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE donations (
  donation_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  activity_id INT NULL,
  amount INT NOT NULL,
  payment_method VARCHAR(30) NOT NULL,
  proof VARCHAR(255) NOT NULL,
  status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  donation_date DATE NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (activity_id) REFERENCES activities(activity_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE donation_receipts (
  receipt_id INT AUTO_INCREMENT PRIMARY KEY,
  donation_id INT NOT NULL UNIQUE,
  receipt_number VARCHAR(40) NOT NULL UNIQUE,
  issued_date DATE NOT NULL,
  receipt_file VARCHAR(255) NOT NULL,
  FOREIGN KEY (donation_id) REFERENCES donations(donation_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE certificates (
  certificate_id INT AUTO_INCREMENT PRIMARY KEY,
  registration_id INT NOT NULL UNIQUE,
  certificate_number VARCHAR(40) NOT NULL UNIQUE,
  issued_date DATE NOT NULL,
  certificate_file VARCHAR(255) NOT NULL,
  FOREIGN KEY (registration_id) REFERENCES registrations(registration_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE feedback (
  feedback_id INT AUTO_INCREMENT PRIMARY KEY,
  registration_id INT NOT NULL UNIQUE,
  rating TINYINT NOT NULL,
  comment TEXT NULL,
  suggestion TEXT NULL,
  submitted_at DATETIME NOT NULL,
  FOREIGN KEY (registration_id) REFERENCES registrations(registration_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Persistensi kelas Report: donasi Verified yang sudah dihitung ke laporan impact (UC-08 -> UC-09).
CREATE TABLE report_donations (
  donation_id INT PRIMARY KEY,
  added_at DATETIME NOT NULL,
  FOREIGN KEY (donation_id) REFERENCES donations(donation_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data awal. Ganti password akun admin sebelum dipakai sungguhan.
INSERT INTO users (name,email,password,phone,role,created_at) VALUES
 ('Admin BIK','admin@bik.test','$2y$10$g9y3TocIRXw080jYkS3aqum8cbfV8utS1isTd32YAbHFYGDD2CRaW','081200000001','admin',NOW()),
 ('Volunteer Contoh','volunteer@bik.test','$2y$10$q3EzRJ8xDn7P45ijbpH2RudMlYc5mKeEg7ntQIBJyD.KRG/PebCgS','081200000002','volunteer',NOW());

INSERT INTO activities (name,description,`date`,`time`,location,capacity,status) VALUES
 ('Bakti Sosial Panti Asuhan','Menemani anak-anak panti belajar, bermain, dan berbagi paket sembako.','2026-12-06','08:00:00','Panti Asuhan Harapan, Surabaya',20,'upcoming'),
 ('Bersih Pantai dan Tanam Mangrove','Memungut sampah di pesisir dan menanam bibit mangrove bersama warga.','2026-12-20','07:00:00','Pantai Kenjeran, Surabaya',30,'upcoming'),
 ('Kelas Literasi Anak Jalanan','Mengajar baca tulis dan berhitung dasar untuk anak-anak komunitas jalanan.','2026-12-13','13:00:00','Taman Flora, Surabaya',10,'upcoming'),
 ('Donor Darah Bersama','Aksi donor darah bekerja sama dengan PMI setempat.','2026-10-18','09:00:00','Aula Kampus, Surabaya',40,'completed');

INSERT INTO documentation (activity_id,title,image,description) VALUES
 (4,'Antrean donor','',  'Peserta mendaftar dan mengisi formulir sebelum donor darah.'),
 (4,'Tim relawan','', 'Tim relawan yang bertugas pada hari kegiatan.');
