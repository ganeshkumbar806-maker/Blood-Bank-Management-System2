CREATE DATABASE IF NOT EXISTS lifeconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lifeconnect;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, email VARCHAR(160) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, role ENUM('admin','donor','hospital') NOT NULL DEFAULT 'donor',
 phone VARCHAR(25), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE donors (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NULL,
 city VARCHAR(100), availability ENUM('available','unavailable') DEFAULT 'available',
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE hospitals (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, hospital_name VARCHAR(160) NOT NULL,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE blood_inventory (
 blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') PRIMARY KEY, units INT NOT NULL DEFAULT 0
);
INSERT INTO blood_inventory(blood_group,units) VALUES ('A+',12),('A-',5),('B+',9),('B-',3),('AB+',4),('AB-',2),('O+',18),('O-',6);
CREATE TABLE blood_requests (
 id INT AUTO_INCREMENT PRIMARY KEY, hospital_id INT NOT NULL,
 blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
 units INT NOT NULL, urgency ENUM('Normal','Urgent','Critical') DEFAULT 'Normal',
 reason VARCHAR(255) NOT NULL, status ENUM('pending','approved','rejected') DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(hospital_id) REFERENCES hospitals(id) ON DELETE CASCADE
);
-- Demo admin: email admin@lifeconnect.test / password Admin@123
INSERT INTO users(name,email,password,role,phone) VALUES
('LifeConnect Admin','admin@lifeconnect.test','$2y$12$mbzvwrdC.AWgBBrn9z382.YQaPvFwNQy3LjKUo4H.rDK5wqYSC8M2','admin','9999999999');
