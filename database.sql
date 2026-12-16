CREATE DATABASE IF NOT EXISTS barangaylink CHARACTER SET utf8mb4;
USE barangaylink;
CREATE TABLE residents (
  resident_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(60) NOT NULL, last_name VARCHAR(60) NOT NULL,
  birthdate DATE NOT NULL, sex ENUM('Male','Female') NOT NULL,
  purok VARCHAR(40) NOT NULL, address VARCHAR(200) NOT NULL,
  contact_no VARCHAR(13) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL, is_active TINYINT NOT NULL DEFAULT 1,
  date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (first_name,last_name,birthdate)
);
CREATE TABLE staff (
  staff_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL, role ENUM('staff','admin') NOT NULL,
  username VARCHAR(40) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
  is_active TINYINT NOT NULL DEFAULT 1
);
