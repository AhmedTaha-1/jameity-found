CREATE DATABASE IF NOT EXISTS jameity_found
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jameity_found;

CREATE TABLE IF NOT EXISTS items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type ENUM('lost', 'found') NOT NULL,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  location VARCHAR(120) NOT NULL,
  item_date DATE NOT NULL,
  contact VARCHAR(120) NOT NULL,
  publisher VARCHAR(80) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO items (type, title, description, location, item_date, contact, publisher) VALUES
('lost', 'بطاقة جامعية', 'بطاقة باسم سارة محمود. لو حد لقاها يا ريت يتواصل معي.', 'مبنى الكلية — الدور الأول', '2026-12-08', 'sara@example.com', 'سارة'),
('found', 'سماعة أذن', 'سماعة واحدة داخل علبة صغيرة، تم العثور عليها بعد المحاضرة.', 'مكتبة الجامعة', '2026-12-09', '01000000000', 'مروان'),
('lost', 'كشكول محاضرات', 'كشكول أزرق لمادة قواعد البيانات، عليه ملصق صغير.', 'قاعة B12', '2026-12-07', 'student@example.com', 'طالب في الفرقة الثانية');
