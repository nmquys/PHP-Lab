-- FoundIt — Campus Lost & Found (PHPLab03 Requirement)
--   mysql -u root -p < database/schema.sql

CREATE DATABASE IF NOT EXISTS foundit
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE foundit;

DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  full_name     VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','user') NOT NULL DEFAULT 'user',
  avatar        VARCHAR(100) NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE items (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  title       VARCHAR(120) NOT NULL,
  description TEXT         NOT NULL,
  category    ENUM('electronics','documents','wallet','clothing','other') NOT NULL,
  location    VARCHAR(100) NOT NULL,
  found_date  DATE         NOT NULL,
  status      ENUM('open','returned') NOT NULL DEFAULT 'open',
  photo       VARCHAR(100) NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_items_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_items_status (status),
  INDEX idx_items_category (category),
  INDEX idx_items_found_date (found_date)
) ENGINE=InnoDB;

-- Tài khoản mẫu:
--   admin   / Admin@123    (role admin)
--   student / Student@123  (role user)  — chủ nhiều tin
--   lan     / Student@123  (role user)  — dùng để thử 403 ownership
INSERT INTO users (username, email, full_name, password_hash, role) VALUES
 ('admin',   'admin@foundit.local',   'Phòng Công tác SV', '$2y$10$iVGIDBFEBVIxNtQ7I.9Jcetv8QsYaWB7QJ8E.bK3WMJAbiGkAtBDG', 'admin'),
 ('student', 'student@foundit.local', 'Nguyễn Văn An',     '$2y$10$pEaXSKTtxi0x8U5a2xXC9.M3WRbd96UmOqu2Yyjb07d6vmzcatBXG', 'user'),
 ('lan',     'lan@foundit.local',     'Trần Thị Lan',      '$2y$10$pEaXSKTtxi0x8U5a2xXC9.M3WRbd96UmOqu2Yyjb07d6vmzcatBXG', 'user');

-- photo = placeholder: ứng dụng vẫn chạy; sinh viên upload ảnh thật khi demo.
-- 10 tin open + 2 tin returned để phân trang (8 tin/trang) và lọc trạng thái.
INSERT INTO items (user_id, title, description, category, location, found_date, status, photo) VALUES
 (2, 'Tai nghe Bluetooth đen', 'Tai nghe over-ear màu đen, còn túi đựng. Nhặt gần ghế đá.', 'electronics', 'Sân A — ghế đá', '2026-12-18', 'open', 'seed-headphones.jpg'),
 (2, 'Thẻ sinh viên khoa CNTT', 'Thẻ SV mã 2211xxxx, tên An, rơi cạnh máy photocopy.', 'documents', 'Thư viện tầng 1', '2026-12-17', 'open', 'seed-card.jpg'),
 (2, 'Ví da nâu có CMND', 'Ví nhỏ, bên trong có CMND và vài tờ tiền lẻ.', 'wallet', 'Căng tin B', '2026-12-16', 'open', 'seed-wallet.jpg'),
 (3, 'Áo khoác denim size M', 'Áo jean xanh, logo nhỏ ở ngực trái.', 'clothing', 'Nhà thể chất', '2026-12-15', 'open', 'seed-jacket.jpg'),
 (3, 'Chuột không dây Logitech', 'Chuột xám, hết pin. Để trên bàn máy 12.', 'electronics', 'Phòng máy B2.04', '2026-12-14', 'open', 'seed-mouse.jpg'),
 (2, 'Chìa khoá xe máy Honda', 'Móc khoá hình mèo. Nhặt ở bãi xe sinh viên.', 'other', 'Bãi xe cổng 2', '2026-12-13', 'open', 'seed-keys.jpg'),
 (3, 'Sạc dự phòng 10000mAh', 'Màu trắng, còn khoảng 40% pin.', 'electronics', 'Hội trường A', '2026-12-12', 'open', 'seed-powerbank.jpg'),
 (2, 'Balo đen có sách Toán', 'Balo laptop, bên trong sách Giải tích 1.', 'clothing', 'Giảng đường C3', '2026-12-11', 'open', 'seed-bag.jpg'),
 (3, 'Kính cận gọng đen', 'Kính cận, hộp màu xanh. Để quên ở bàn đọc.', 'other', 'Thư viện tầng 2', '2026-12-10', 'open', 'seed-glasses.jpg'),
 (2, 'USB Kingston 32GB', 'USB bạc, không dán nhãn. Cắm sẵn ở máy 03.', 'electronics', 'Phòng máy A1.12', '2026-12-09', 'open', 'seed-usb.jpg'),
 (3, 'Ví canvas đã trả', 'Đã liên hệ chủ và trả lại tại văn phòng khoa.', 'wallet', 'Khoa CNTT', '2026-12-01', 'returned', 'seed-wallet2.jpg'),
 (2, 'Áo mưa đã trả', 'Chủ đến nhận tại căng tin.', 'clothing', 'Căng tin A', '2026-11-28', 'returned', 'seed-raincoat.jpg');
