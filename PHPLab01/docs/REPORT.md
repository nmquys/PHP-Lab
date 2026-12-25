# PHP-Lab01 Report

**MSSV:** 22110179  
**Họ tên:** NguyenMinhQuy  
**Bài toán:** A — SmartCafe Billing  
**GitHub:** *(dán link repository sau khi push)*  
**Deadline email:** 12/10/2026 — `22110179_NguyenMinhQuy_PHP-Lab01`

---

## 2. Environment

- Editor: VS Code / Cursor
- PHP: CLI (`php index.php`) và Apache/XAMPP localhost
- URL: `http://localhost/PHPLab01-SmartCafe/`
- Git: local repo + GitHub remote (xem mục 9)

Nếu máy chưa có PHP/Git/XAMPP: cài theo Instruction Lab01, copy project vào `htdocs`, Start Apache, rồi mở URL trên.

---

## 3. Problem & Business Rules

SmartCafe tính hóa đơn một đơn đồ uống. Input được mô phỏng bằng biến (không form/HTTP thật).

**Input mặc định**

- `$productName = "Salt Coffee"` (string)
- `$unitPrice = 45000` (int)
- `$rawQuantity = "3"` (string — data boundary)
- `$customerStatus = "MEMBER"` (string)
- `$productAvailable = true` (bool)
- `$specialNote = null` (null)

**Constants**

```php
const CURRENCY = "VND";
const MEMBER_DISCOUNT_RATE = 0.10;
const MEMBER_MIN = 90000;
const PACKAGING_FEE_PER_ITEM = 2000;
const SERVICE_RATE = 0.05;
```

**Công thức**

1. `$quantity = (int) $rawQuantity`
2. `$subtotal = $unitPrice * $quantity`
3. `$isMember = $customerStatus === "MEMBER"`
4. `$isDiscountEligible = $isMember && $subtotal >= MEMBER_MIN`
5. `$discount = $isDiscountEligible ? $subtotal * MEMBER_DISCOUNT_RATE : 0`
6. `$afterDiscount = $subtotal - $discount`
7. `$packagingFee = $quantity * PACKAGING_FEE_PER_ITEM`
8. `$serviceFee = $afterDiscount * SERVICE_RATE`
9. `$total = $subtotal - $discount + $packagingFee + $serviceFee`
10. `$canOrder = $productAvailable && ($quantity > 0) && ($isMember || $customerStatus === "GUEST")`

---

## 4. Type Boundary

`$rawQuantity` cố ý là string `"3"` để giống input web.

```php
$rawQuantityType = gettype($rawQuantity); // string
$quantity = (int) $rawQuantity;
$quantityType = gettype($quantity);       // integer
```

Giá trị nhìn bằng mắt đều là 3, nhưng type khác nhau. Arithmetic dùng `$quantity` (int), không nhân trực tiếp raw string. Receipt HTML in type trước/sau cast.

Các scalar type trong bài: string (`$productName`), int (`$unitPrice`), float (SERVICE_RATE, `$serviceFee`), bool (`$productAvailable`), null (`$specialNote`).

---

## 5. Business Calculation

Logic nằm ở `src/smartcafe.php`. Happy path (T1):

| Biến | Giá trị |
| --- | --- |
| quantity | 3 |
| subtotal | 135000 |
| discount | 13500 |
| packagingFee | 6000 |
| serviceFee | 6075 |
| total | 133575 |
| status | READY TO ORDER |

Operators dùng: `*` `-` `+` (arithmetic), `=` `.=` (assignment), `>=` `>` (comparison), `===` (strict), `&&` `||` (logical), `.` (concatenation), parentheses cho total.

---

## 6. Web Receipt

`views/receipt.php` chỉ hiển thị bằng `<?= ... ?>`: Product, Unit Price, Quantity, Subtotal, Discount, Packaging Fee, Service Fee, Total, Status.

Không nhồi công thức business vào view.

---

## 7. Manual Test Matrix

Xem `docs/TEST-MATRIX.md`. Tóm tắt:

| Case | Expected total / status | Kết luận |
| --- | --- | --- |
| T1 MEMBER qty 3 | 133575 / READY | Pass |
| T2 GUEST qty 3 | 147750 / READY | Pass |
| T3 MEMBER qty 2 (đúng MEMBER_MIN) | 89050 / READY | Pass |
| T4 qty 0 | BLOCKED vì `$hasValidQuantity` | Pass |

---

## 8. Professional Refactor

**Trước:** `basic/index.php` — một file chứa constants, data, inspect, tính toán, echo, HTML.

**Sau:**

```
PHPLab01-SmartCafe/
├── index.php                 # entry: require_once theo thứ tự
├── config/constants.php      # rule cố định
├── data/smartcafe-data.php   # raw input, chưa cast
├── src/smartcafe.php         # cast + business logic
├── views/receipt.php         # HTML output
├── basic/index.php           # bản Basic để đối chiếu
└── .gitignore
```

Cùng test data T1–T4 cho total/status giống bản Basic.

---

## 9. Git/GitHub

Commit progression gợi ý:

1. `chore: initialize PHP assignment`
2. `feat: add raw data and constants`
3. `feat: add calculations and receipt`
4. `refactor: split config data logic view`
5. `docs/test: add manual test evidence`

Branch/PR: `feature/checkout-receipt` → `main`.

Workflow: `git pull` → sửa → `php index.php` → `git add` → `git commit` → `git push`.

---

## 10. Problem Solving

### 2.1 Raw numeric string có khoảng trắng

**Vấn đề:** `" 3 "` hoặc `" 8.5 "` vẫn có thể cast thành số.

**Nguyên nhân/risk:** Cast trực tiếp `(int)" 3 "` thường ra 3, nên dễ tưởng input đã sạch. Khoảng trắng, dấu phẩy, chuỗi rỗng vẫn là data bẩn.

**Thay đổi:** Normalize trước: giữ `$rawQuantity`, tạo `$trimmedQuantity = trim($rawQuantity)` rồi `$quantity = (int) $trimmedQuantity`. Không gộp một tên.

**Kiểm tra:** `var_dump($rawQuantity)` ngay sau khi nhận input; `var_dump($quantity)` sau cast. Chuỗi rỗng `""`: `(int)""` = 0 → quantity gate fail → BLOCKED. Cần xác nhận với BA trước khi tự coi empty = 0 hay invalid riêng.

### 2.2 Threshold đổi từ >= sang >

**Vấn đề:** Benefit chỉ khi lớn hơn threshold.

**Thay đổi:** `$subtotal >= MEMBER_MIN` thành `$subtotal > MEMBER_MIN`.

**Test:** T3 (subtotal = 90000) Expected đổi từ có discount 9000 sang discount 0. T1 (135000) không đổi.

**Risk:** Chỉ test giá trị rất lớn thì cả `>` và `>=` đều pass → bỏ sót regression tại biên.

### 2.3 Strict equality và type mismatch

`$customerStatus === 1` với `"1"` cho **false** vì `===` so sánh value **và** type (string ≠ int).

Không nên đổi thành `==` chỉ để test pass: `==` juggling (`"1abc" == 1` có thể true) làm gate sai.

Nếu contract là integer: `$rawCustomerStatus = "1"; $customerStatus = (int) $rawCustomerStatus;` rồi `=== 1`.

### 2.4 Constant TAX_RATE / SERVICE_RATE = 10 thay vì 0.10

**Hướng sai:** phí/thuế lớn gấp 100 lần; total tăng mạnh.

Constant dùng ở nhiều công thức; sai một chỗ làm mọi đơn hàng sai, khác biến local chỉ ảnh hưởng một nhánh.

**Test phát hiện:** quantity=1, tắt discount, so sánh serviceFee với `afterDiscount * 0.05`. Nếu SERVICE_RATE=10 thì serviceFee ≈ 10 lần afterDiscount — lệch quá rõ.

### 2.5 Công thức dài

Một expression vẫn chạy nhưng khó review, khó chèn `var_dump`, khó biết bước nào sai.

Biến trung gian: `$subtotal`, `$afterDiscount`, `$packagingFee`, `$serviceFee`, `$total`.

Parentheses làm rõ precedence: `$total = ($subtotal - $discount) + $packagingFee + $serviceFee`.

### 2.6 Refactor đổi behavior

So sánh boundary: constants, raw data, giá trị sau cast, từng intermediate, HTML output.

`require_once` sai thứ tự (logic trước constants) → constant chưa định nghĩa / notice / kết quả sai.

Phải chạy lại cùng Test Data Matrix vì refactor chỉ được đổi cấu trúc, không đổi rule.

### 2.7 View tự tính formula

Vi phạm trách nhiệm: `src/` tính, `views/` chỉ render.

Hai công thức khác nhau → CLI/debug một số, browser một số khác.

Refactor: tính `$total` trong `src/smartcafe.php`; view chỉ `<?= $total ?>`.

### 2.8 Git remote có commit mới

`git pull` → sửa → `php index.php` → `git add <file>` → `git commit` → `git push`.

Sau conflict: resolve xong chạy lại CLI + 4 test cases rồi mới commit.

Commit nhỏ theo progression dễ review hơn một commit chứa cả lab.

---

## 11. Interview Questions

1. `<?php` mở khối PHP; `;` kết thúc statement. Thiếu `;` → Parse error, thường báo ở token/dòng kế tiếp.
2. Variable `$name` thay đổi được; `const NAME` không đổi sau khi khai báo, không có `$`, UPPER_SNAKE_CASE. Dùng constant cho tax/discount/shipping cố định.
3. Tên biến bắt đầu `$`, chữ cái/`_`, không bắt đầu bằng số, phân biệt hoa thường. `$price` và `$Price` là hai biến khác nhau.
4. Dynamic typing: không khai báo type cố định; cùng biến có thể gán string rồi int.
5. `echo` in giá trị; `var_dump()` in giá trị **và** type — phù hợp debug data boundary.
6. string `"Salt Coffee"`; int `45000`; float `0.05` / `$serviceFee`; bool `true`; null `$specialNote`.
7. Explicit casting: `(int)`, `(float)`. Raw `"3"` phải thành int trước khi nhân để không lệ thuộc juggling.
8. Type juggling: PHP tự đổi type trong expression. Nguy hiểm vì `"3abc" * 2` có thể thành 6. Nên normalize rõ.
9. `==` so sánh sau khi juggling; `===` so sánh value + type. `"1" == 1` true, `"1" === 1` false.
10. `*` subtotal/fee/discount; `-` trừ discount; `+` cộng phí.
11. `$canOrder = $inStock && $hasValidQuantity && $isValidCustomer` — tất cả điều kiện phải đúng.
12. `.` nối string, `.=` nối rồi gán. `+` là cộng số; `"Total: " + 1` không phải concatenation.
13. `*` trước `+`. Thiếu ngoặc có thể tính tax sai. Dùng parentheses + biến trung gian.
14. `<?= $total ?>` in expression trong HTML. Nhồi công thức vào view làm trùng logic, khó test.
15. Bỏ `?>` ở file PHP thuần tránh whitespace/BOM sau tag làm hỏng header/output.
16. CLI: debug nhanh syntax/data. Apache/localhost: xem HTML như user.
17. `index.php` điều phối; `config/` constant; `data/` raw input; `src/` tính toán; `views/` HTML.
18. `$rawQuantity` vs `$quantity` cho thấy biên nhận data và biên đã sạch.
19. `require_once` ghép file, tránh nạp trùng — tổ chức project, không phải trọng tâm S03.
20. `add` stage; `commit` lưu snapshot; `pull` lấy remote; `push` gửi local commit lên GitHub.

### Code Interview

**A.** Parse error gần dòng `$quantity` vì thiếu `;` sau `45000`. Parser báo token kế tiếp. Sửa: `$price = 45000;`

**B.** `string(1) "3"` rồi `int(3)`. Cùng giá trị 3, khác type.

**C.** `bool(true)` và `bool(false)`. `==` juggling; `===` fail vì string vs int.

**D.** Sai `+`. Đúng: `echo $product . ": " . $total . " VND";`

**E.** `$shipping * (1 + TAX_RATE)` chỉ nhân tax vào shipping. Đúng: `$beforeTax = $subtotal - $discount + $shipping; $total = $beforeTax * (1 + TAX_RATE);` hoặc `$beforeTax + $beforeTax * TAX_RATE`.

**F.** View đang tính business. Chuyển công thức sang `src/`, view: `<p>Total: <?= $total ?> VND</p>`.

---

## 12. Self-check

Hoàn thành: SmartCafe Basic + Professional, type boundary, operators, 4 test cases, report, cấu trúc bắt buộc.

Cần bổ sung trên máy sinh viên: cài PHP/XAMPP + Git, chụp Apache Running, push GitHub, dán link repo vào report, xuất PDF `22110179_NguyenMinhQuy_PHP-Lab01.pdf`.

Lỗi đã xử lý khi thiết kế: raw quantity là string; threshold `>=`; status dùng `===`; total tách biến trung gian; view không tính lại formula.
