# GitHub + nộp bài (22110179)

Máy hiện tại chưa có `git` / `php` / XAMPP. Làm các bước này trên máy đã cài theo Instruction Lab01.

## 1. Copy vào htdocs

Windows: `C:\xampp\htdocs\PHPLab01-SmartCafe\`  
macOS: `/Applications/XAMPP/xamppfiles/htdocs/PHPLab01-SmartCafe/`

Start Apache → mở `http://localhost/PHPLab01-SmartCafe/`

CLI:

```bash
php index.php
php basic/index.php
```

## 2. Git progression

Trong thư mục project:

```bash
git init
git branch -M main
git add .gitignore README.md
git commit -m "chore: initialize PHP assignment"

git add config/constants.php data/smartcafe-data.php
git commit -m "feat: add raw data and constants"

git add basic/index.php
git commit -m "feat: add calculations and receipt"

git add index.php src/smartcafe.php views/receipt.php
git commit -m "refactor: split config data logic view"

git add docs
git commit -m "docs/test: add manual test evidence"
```

Tạo repo GitHub tên `PHPLab01-SmartCafe` (account của bạn, không copy URL thầy).

```bash
gh auth login
git remote add origin https://github.com/<username>/PHPLab01-SmartCafe.git
git push -u origin main

git checkout -b feature/checkout-receipt
git push -u origin feature/checkout-receipt
```

Trên GitHub: Create Pull Request `feature/checkout-receipt` → `main`, mô tả test T1–T4, rồi Merge. Local:

```bash
git checkout main
git pull
```

Dán link repository vào `docs/REPORT.md` và file HTML report.

## 3. Xuất PDF

Mở `docs/22110179_NguyenMinhQuy_PHP-Lab01.html` trong Chrome → Print → Save as PDF.

Tên file: `22110179_NguyenMinhQuy_PHP-Lab01.pdf`

Chèn ảnh: Apache Running, CLI `php index.php`, browser receipt, GitHub commits/PR.

## 4. Email

- Tiêu đề: `22110179_NguyenMinhQuy_PHP-Lab01`
- Gửi: tuantran261083course@gmail.com
- Nội dung: đã làm đủ Phần 1 (SmartCafe) + Phần 2 + Phần 3; link GitHub
- File đính kèm: PDF report
- Deadline: 12/10/2026
