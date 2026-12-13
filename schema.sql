CREATE DATABASE IF NOT EXISTS osis_spp_asahan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE osis_spp_asahan;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE candidates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  number TINYINT NOT NULL UNIQUE,
  president_name VARCHAR(150) NOT NULL,
  vice_name VARCHAR(150) NOT NULL,
  vision TEXT NULL,
  mission TEXT NULL,
  photo_path VARCHAR(255) NULL,
  active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE votes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  candidate_id INT NOT NULL,
  voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vote_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_vote_candidate FOREIGN KEY (candidate_id) REFERENCES candidates(id)
);

INSERT INTO candidates (number,president_name,vice_name) VALUES
(1,'Erika Pebrianti Simangusong','Nada Oktari Jayanti Br Sirait'),
(2,'Alfi','Una'),
(3,'Andika Roberto M','Bayu Permana'),
(4,'Syamil Yusuf Abdurrahim','Riska Amelia'),
(5,'Siti Fatika Aulia','Cinta Radisti'),
(6,'Fathia Ninda Citra','M. Fadli Alfikri');
