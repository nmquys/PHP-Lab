# Hướng dẫn commit source PHPLab02 lên GitHub

Repository đích: https://github.com/nmquys/PHP-Lab02

## 1. Mở terminal đúng thư mục

```bash
cd /home/nmquys/Projects/PHPLab02
```

Kiểm tra tình trạng hiện tại:

```bash
git status
```

Thư mục hiện chưa được khởi tạo Git. Tiếp tục theo mục 2 nếu repository GitHub còn trống. Nếu repository GitHub đã có README hoặc commit, xem mục 7 trước để tránh ghi đè lịch sử.

## 2. Khởi tạo Git và kiểm tra danh tính commit

```bash
git init -b main
git config user.name "Nguyen Minh Quy"
git config user.email "EMAIL_GITHUB_CUA_BAN"
```

Thay `EMAIL_GITHUB_CUA_BAN` bằng email gắn với tài khoản GitHub của bạn. Email này được ghi vào metadata commit; không nhập mật khẩu hay access token vào file source.

## 3. Stage source và tài liệu cần nộp

```bash
git add assets data lib *.php README.md REPORT.md HUONG_DAN_COMMIT_GITHUB.md 22110179_NguyenMinhQuy_PHP-Lab02.pdf
```

Kiểm tra những gì sắp được commit:

```bash
git status --short
git diff --cached --check
git diff --cached --stat
```

Chỉ tiếp tục nếu danh sách có đúng source PHP, thư mục `assets/`, `data/`, `lib/`, README, report và hướng dẫn. Không stage file chứa mật khẩu, token hoặc dữ liệu cá nhân không cần thiết.

## 4. Tạo commit

```bash
git commit -m "Add PHPLab02 workshop booking portal"
```

Nếu Git báo chưa biết tên/email, kiểm tra lại mục 2 rồi chạy lại commit. Xem commit vừa tạo:

```bash
git log -1 --oneline
```

## 5. Gắn GitHub remote

```bash
git remote add origin https://github.com/nmquys/PHP-Lab02.git
git remote -v
```

## 6. Push nhánh main

```bash
git push -u origin main
```

Nếu Git yêu cầu xác thực, dùng cửa sổ đăng nhập của Git Credential Manager hoặc trình duyệt. Không dán mật khẩu/access token vào source, report hoặc commit.

Mở https://github.com/nmquys/PHP-Lab02 để xác nhận source, README, PDF và commit đã xuất hiện. Chụp trang repository và commit history làm evidence E10.

## 7. Nếu GitHub repository đã có nội dung

Không dùng `git push --force`. Nếu push bị từ chối vì remote có commit trước, cách an toàn là clone repository vào một thư mục riêng, sao chép các file source của project vào clone đó, sau đó stage, commit và push từ thư mục clone:

```bash
cd /home/nmquys/Projects
git clone https://github.com/nmquys/PHP-Lab02.git PHP-Lab02-github
```

Sao chép source và tài liệu cần nộp vào `PHP-Lab02-github`, không ghi đè file khác mà bạn muốn giữ. Sau đó:

```bash
cd /home/nmquys/Projects/PHP-Lab02-github
git status --short
git add assets data lib *.php README.md REPORT.md HUONG_DAN_COMMIT_GITHUB.md 22110179_NguyenMinhQuy_PHP-Lab02.pdf
git diff --cached --check
git commit -m "Add PHPLab02 workshop booking portal"
git push
```

Nếu clone đã có các file cùng tên, kiểm tra khác biệt trước khi thay thế. Không xóa hay force-push lịch sử repository.