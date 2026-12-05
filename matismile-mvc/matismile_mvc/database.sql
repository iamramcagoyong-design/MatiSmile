-- MatiSmile database. Import in phpMyAdmin or MySQL Workbench.
CREATE DATABASE IF NOT EXISTS matismile CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE matismile;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(20) NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clinics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  address VARCHAR(255) NOT NULL,
  latitude DECIMAL(10,7) NOT NULL,
  longitude DECIMAL(10,7) NOT NULL,
  phone VARCHAR(30) NULL,
  opening_time TIME NOT NULL DEFAULT '09:00:00',
  closing_time TIME NOT NULL DEFAULT '17:00:00',
  photo VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  clinic_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  duration_minutes INT NOT NULL DEFAULT 30,
  FOREIGN KEY (clinic_id) REFERENCES clinics(id) ON DELETE CASCADE
);

CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  clinic_id INT NOT NULL,
  service_id INT NOT NULL,
  appointment_date DATE NOT NULL,
  appointment_time TIME NOT NULL,
  status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (clinic_id) REFERENCES clinics(id) ON DELETE CASCADE,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  appointment_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  method VARCHAR(30) NULL,
  reference_no VARCHAR(100) NULL,
  status ENUM('unpaid','paid','failed','refunded') NOT NULL DEFAULT 'unpaid',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  clinic_id INT NOT NULL,
  rating TINYINT NOT NULL,
  comment TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (clinic_id) REFERENCES clinics(id) ON DELETE CASCADE
);

-- Sample data so the map and booking work right away.
-- Replace these with real clinics from the admin panel.
INSERT INTO clinics (name, address, latitude, longitude, phone, opening_time, closing_time) VALUES
('Sample Dental Clinic A', 'Rizal Street, Central, Mati City', 6.9553000, 126.2169000, '0912 000 0001', '09:00:00', '17:00:00'),
('Sample Dental Clinic B', 'Sicao Road, Mati City', 6.9490000, 126.2230000, '0912 000 0002', '08:00:00', '16:00:00'),
('Sample Dental Clinic C', 'Dahican Road, Mati City', 6.9400000, 126.2330000, '0912 000 0003', '10:00:00', '18:00:00');
INSERT INTO services (clinic_id, name, price, duration_minutes)
SELECT c.id, s.n, s.p, s.d FROM clinics c JOIN (
  SELECT 'Consultation' n, 300 p, 30 d UNION ALL SELECT 'Oral prophylaxis', 500, 60
  UNION ALL SELECT 'Tooth extraction', 600, 60 UNION ALL SELECT 'Dental filling', 800, 60
) s;
