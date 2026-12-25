# PHPLab03 — CRUD PDO and Auth

Sinh viên: **22110179 — Nguyễn Minh Quý**

- **1A MiniShop** (`minishop/`): chạy lại Instruction — PDO, CRUD, Auth, Upload.
- **1B FoundIt** (`foundit/`): Campus Lost & Found — listing, ownership, upload ảnh bắt buộc.
- **Report:** `22110179_NguyenMinhQuy_PHP-Lab03.pdf`

## Chạy nhanh (XAMPP)

1. Copy `minishop/` và `foundit/` vào `htdocs`.
2. Start Apache + MySQL.
3. phpMyAdmin → import `minishop/database/schema.sql` rồi `foundit/database/schema.sql`.
4. Copy `config.example.php` → `config.php` nếu chưa có; sửa user/mật khẩu MySQL.
5. MiniShop: http://localhost/minishop/db_test.php  
   FoundIt: http://localhost/foundit/db_test.php

Tài khoản mẫu (cả hai app): `admin` / `Admin@123`, `student` / `Student@123`.  
FoundIt thêm `lan` / `Student@123` để thử 403 (ownership).

Ảnh giả mạo: `sample-images/fake-image.jpg` (phải bị từ chối).

## GitHub

Tạo repo **mới** (đừng đẩy vào PHP-Lab02). Lệnh nằm ở cuối report và trong tin nhắn nộp bài.
