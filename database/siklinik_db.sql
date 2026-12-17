CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','patient') NOT NULL DEFAULT 'patient',
 created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS patients (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL UNIQUE,
 nik VARCHAR(25) NOT NULL UNIQUE,
 address TEXT NOT NULL,
 age TINYINT UNSIGNED NOT NULL,
 CONSTRAINT fk_patient_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS queues (
 id INT AUTO_INCREMENT PRIMARY KEY,
 patient_id INT NULL,
 patient_name VARCHAR(120) NOT NULL,
 nik VARCHAR(25) NOT NULL,
 address TEXT NOT NULL,
 age TINYINT UNSIGNED NOT NULL,
 poli ENUM('Umum','Gigi','THT','Kandungan','Bedah','Mata') NOT NULL,
 category ENUM('UMUM','IBU_HAMIL','LANSIA') NOT NULL DEFAULT 'UMUM',
 queue_no VARCHAR(20) NOT NULL,
 status ENUM('pending','verified','called','done','rejected') NOT NULL DEFAULT 'pending',
 is_offline TINYINT(1) NOT NULL DEFAULT 0,
 queue_date DATE NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NULL,
 INDEX idx_queue_date_status (queue_date,status),
 INDEX idx_queue_number_date (queue_date,queue_no),
 CONSTRAINT fk_queue_patient FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
