# PHPLab01 — SmartCafe Billing

Sinh viên: **22110179 — NguyenMinhQuy**  
Bài toán: Lựa chọn A — SmartCafe Billing  
Phạm vi: PHP Lab01 (không database, không OOP, không form thật)

## Chạy project

```bash
php index.php
php basic/index.php
```

Browser (Apache/XAMPP đang chạy):

```
http://localhost/PHPLab01-SmartCafe/
```

Nếu project không nằm trong `htdocs`, copy thư mục vào htdocs rồi mở URL trên.

## Business rules

| Rule | Công thức / điều kiện |
| --- | --- |
| Subtotal | `unitPrice * quantity` |
| Member discount | `customerStatus === "MEMBER"` AND `subtotal >= MEMBER_MIN` → `subtotal * 0.10` |
| Packaging | `quantity * PACKAGING_FEE_PER_ITEM` |
| Service fee | `afterDiscount * SERVICE_RATE` |
| Total | `subtotal - discount + packagingFee + serviceFee` |
| Gate | READY khi `quantity > 0` AND `productAvailable` AND status là `MEMBER` hoặc `GUEST` |

## Constants

- `CURRENCY = "VND"`
- `MEMBER_DISCOUNT_RATE = 0.10`
- `MEMBER_MIN = 90000`
- `PACKAGING_FEE_PER_ITEM = 2000`
- `SERVICE_RATE = 0.05`

Happy-path input: Salt Coffee, 45000 VND, raw quantity `"3"`, MEMBER, in stock.
