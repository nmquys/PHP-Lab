# FoundIt — Campus Lost & Found (PHPLab03 Requirement)

Sinh viên đăng tin nhặt được đồ trong khuôn viên. Khách xem danh sách/chi tiết;
người đăng và admin quản lý tin (sửa, xoá, đánh dấu đã trả). Ảnh bắt buộc khi đăng tin.

## Chạy bằng XAMPP

1. Copy thư mục `foundit/` vào `htdocs`.
2. Start Apache + MySQL.
3. phpMyAdmin → SQL → dán `database/schema.sql` → Go.
4. Sửa `config.php` nếu MySQL không phải root / mật khẩu rỗng / cổng 3306.
5. Mở http://localhost/foundit/db_test.php rồi http://localhost/foundit/

## PHP built-in server

```bash
cd foundit
php -S localhost:8001
```

MySQL vẫn phải đang chạy và đã import `schema.sql`.

## Tài khoản mẫu

| Username | Mật khẩu | Vai trò |
|---|---|---|
| admin | Admin@123 | admin |
| student | Student@123 | user (nhiều tin) |
| lan | Student@123 | user (để thử 403) |

## Ảnh thử upload

`sample-images/` có ảnh thật (`*.jpg`, `avatar-*.png`) và `fake-image.jpg`
(file văn bản đổi đuôi — phải bị từ chối vì finfo nhận `text/plain`).

## Phân quyền

| Hành động | Khách | User | Chủ tin | Admin |
|---|---|---|---|---|
| Xem danh sách / chi tiết | ✓ | ✓ | ✓ | ✓ |
| Xem email người đăng | | ✓ | ✓ | ✓ |
| Đăng tin | | ✓ | ✓ | ✓ |
| Sửa / xoá / đổi trạng thái tin | | | ✓ | ✓ |
| Đổi vai trò user | | | | ✓ (không tự đổi mình) |
