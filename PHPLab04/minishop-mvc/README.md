# MiniShop MVC — PHPLab04 (OOP · MVC · Routing)

Ứng dụng mẫu của **PHPLab04 – Instruction**. Yêu cầu PHP ≥ 8.1 và MySQL/MariaDB (XAMPP 8.1+ là đủ).

## 1. Tạo database
phpMyAdmin → tab SQL → dán toàn bộ `database/schema.sql` → Go
(tạo database `minishop_mvc`, không ảnh hưởng database `minishop` của Lab03).

Sửa `config/config.php` nếu MySQL có mật khẩu hoặc dùng cổng khác 3306.

## 2. Chạy — chọn một trong hai cách

**Cách A — Terminal (khuyên dùng khi học Routing):**
```
cd minishop-mvc
php -S localhost:8000 -t public
```
Mở http://localhost:8000

**Cách B — XAMPP:** copy cả thư mục `minishop-mvc` vào `htdocs/`, Start Apache + MySQL,
mở http://localhost/minishop-mvc/ (cần mod_rewrite và `AllowOverride All` — mặc định của XAMPP).

## 3. Tài khoản mẫu
- `admin / Admin@123` — quản trị (thêm/sửa/xoá sản phẩm, xem mọi đơn)
- `student / Student@123` — người dùng thường

## 4. Thử nhanh
- http://localhost:8000/products/999 → 404, http://localhost:8000/products/1/delete → 405
- http://localhost:8000/config/config.php → 404 (file cấu hình không lộ ra ngoài)
- Upload `sample-images/fake-image.jpg` (file văn bản đổi đuôi .jpg) khi thêm sản phẩm → bị từ chối
- `php tests/product_entity_check.php` → thử class Product không cần web server

## 5. Cấu trúc
```
public/        web root: index.php (front controller), assets/, uploads/
config/        config.php, routes.php (bảng route)
app/core/      Router, View, Controller, Model, Database, Auth, Csrf, Flash, helpers
app/models/    Product, User (entity) + ProductModel, UserModel, OrderModel
app/services/  Cart, ImageUploader, payments/ (interface PaymentMethod + COD, chuyển khoản)
app/controllers/, app/views/
```
