CREATE DATABASE IF NOT EXISTS trodb;
USE trodb;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
);

INSERT INTO admins (username, password) VALUES ('admin', 'password');

CREATE TABLE IF NOT EXISTS dorms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    university VARCHAR(100),
    address VARCHAR(200),
    availability TINYINT(1) DEFAULT 1
);

-- Insert sample data
INSERT INTO dorms (university, address, availability) VALUES 
('Đại học Mỏ - Địa chất', 'Số 1, Đường A, Cầu Giấy', 1),
('Đại học Mỏ - Địa chất', 'Số 2, Đường B, Cầu Giấy', 1),
('Đại học Mỏ - Địa chất', 'Số 3, Đường C, Cầu Giấy', 0),
('Đại học Bách khoa Hà Nội', 'Số 1, Đường X, Hai Bà Trưng', 1),
('Đại học Bách khoa Hà Nội', 'Số 2, Đường Y, Hai Bà Trưng', 1),
('Đại học Bách khoa Hà Nội', 'Số 3, Đường Z, Hai Bà Trưng', 1),
('Đại học Quốc gia Hà Nội', 'Số 1, Đường P, Thanh Xuân', 1),
('Đại học Quốc gia Hà Nội', 'Số 2, Đường Q, Thanh Xuân', 0),
('Đại học Quốc gia Hà Nội', 'Số 3, Đường R, Thanh Xuân', 1),
('Đại học Sư phạm Hà Nội', 'Số 1, Đường M, Cầu Giấy', 1),
('Đại học Sư phạm Hà Nội', 'Số 2, Đường N, Cầu Giấy', 1),
('Đại học Sư phạm Hà Nội', 'Số 3, Đường O, Cầu Giấy', 1),
('Đại học Kinh tế Quốc dân', 'Số 1, Đường U, Hai Bà Trưng', 1),
('Đại học Kinh tế Quốc dân', 'Số 2, Đường V, Hai Bà Trưng', 0),
('Đại học Kinh tế Quốc dân', 'Số 3, Đường W, Hai Bà Trưng', 1),
('Đại học Ngoại thương', 'Số 1, Đường D, Cầu Giấy', 1),
('Đại học Ngoại thương', 'Số 2, Đường E, Cầu Giấy', 1),
('Đại học Ngoại thương', 'Số 3, Đường F, Cầu Giấy', 1);

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    phone VARCHAR(20),
    hometown VARCHAR(100),
    address VARCHAR(200),
    price VARCHAR(50)
);