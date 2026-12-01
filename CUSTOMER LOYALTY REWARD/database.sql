CREATE DATABASE IF NOT EXISTS boxback CHARACTER SET utf8mb4;
USE boxback;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(80) NOT NULL,email VARCHAR(120) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('customer','admin') DEFAULT 'customer',points INT DEFAULT 0,lifetime_points INT DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE box_codes(id INT AUTO_INCREMENT PRIMARY KEY,code VARCHAR(14) NOT NULL UNIQUE,points INT NOT NULL,batch VARCHAR(60) NOT NULL,redeemed_by INT NULL,redeemed_at DATETIME NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(redeemed_by) REFERENCES users(id));
CREATE TABLE rewards(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(100) NOT NULL,description VARCHAR(255),cost INT NOT NULL,stock INT NOT NULL DEFAULT 0,active TINYINT DEFAULT 1);
CREATE TABLE redemptions(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,reward_id INT NOT NULL,cost INT NOT NULL,status ENUM('pending','shipped','cancelled') DEFAULT 'pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id),FOREIGN KEY(reward_id) REFERENCES rewards(id));
CREATE TABLE transactions(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,type ENUM('earn','spend','refund') NOT NULL,points INT NOT NULL,note VARCHAR(150),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id));
INSERT INTO users(name,email,password,role) VALUES('Factory Admin','admin@boxback.local','$2y$12$RJc.C1H9XSBoSBnrBW8RbuQwf1ymj47OfDFDOvzeeyjEP9108lZMK','admin');
INSERT INTO rewards(title,description,cost,stock) VALUES
('Branded tote bag','Heavy canvas tote with the factory mark.',150,40),
('Free box, your choice','One box of any product, shipped to you.',400,25),
('Factory tour for two','Guided visit of the production floor.',900,10),
('Limited edition gift set','Seasonal set packed by our team.',1500,5);
