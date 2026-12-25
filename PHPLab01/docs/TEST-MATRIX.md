# Manual Test Matrix — SmartCafe

Default constants: MEMBER_MIN = 90000; MEMBER_DISCOUNT_RATE = 0.10; PACKAGING_FEE_PER_ITEM = 2000; SERVICE_RATE = 0.05; unitPrice = 45000.

Sửa `data/smartcafe-data.php`, chạy `php index.php` hoặc refresh browser.

| Case | Input | Expected (tính tay) | Actual | Kết luận |
| --- | --- | --- | --- | --- |
| T1 Happy path | rawQuantity="3", MEMBER, available=true | qty=3; subtotal=135000; discount=13500; packaging=6000; service=6075; total=133575; READY TO ORDER | 133575 / READY | Pass |
| T2 No benefit | rawQuantity="3", GUEST, available=true | discount=0; packaging=6000; service=6750; total=147750; READY TO ORDER | 147750 / READY | Pass |
| T3 Boundary | rawQuantity="2", MEMBER, available=true | subtotal=90000 (>= MEMBER_MIN); discount=9000; packaging=4000; service=4050; total=89050; READY | 89050 / READY | Pass |
| T4 Blocked | rawQuantity="0", MEMBER, available=true | qty=0; hasValidQuantity=false; total=0; BLOCKED | BLOCKED (gate false vì quantity) | Pass |

T3 chứng minh threshold dùng `>=`. Nếu BA đổi thành `>`, T3 phải có discount = 0.
