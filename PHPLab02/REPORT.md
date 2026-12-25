# PHPLab02 - Workshop Booking Portal
## Báo cáo bài tập: Booking Detail & Edit Booking

### Thông tin sinh viên
- Họ tên: **Nguyen Minh Quy**
- MSSV: **22110179**
- Repository GitHub: https://github.com/nmquys/PHP-Lab02
- Môi trường chạy: XAMPP/Apache trên localhost; PHP session hoạt động.

Các bước chạy và kết quả dưới đây được ghi theo lần kiểm thử trên localhost ngày 2026-11-05.

## 1. Cài đặt và chạy ứng dụng

Ứng dụng kế thừa cấu trúc PHPLab02 Instruction, không dùng database, framework hay đăng nhập thật. Chạy bằng XAMPP hoặc PHP built-in server, truy cập qua `http://localhost`, không mở bằng `file://`.

| Thành phần | Trách nhiệm |
|---|---|
| `data/workshops.php` | Catalog workshop và phí do server quản lý |
| `lib/functions.php` | Escape, normalize, validation, tra booking, CSRF và redirect |
| `lib/bootstrap.php` | Session, CSRF token, catalog và theme |
| `index.php` | Catalog, tìm kiếm/lọc bằng GET và form chọn theme |
| `booking.php` | Form booking, POST, validation và ghi session |
| `dashboard.php` | Danh sách booking và các liên kết thao tác |
| `booking_detail.php` | Xem chi tiết chỉ đọc qua GET `ref` |
| `booking_edit.php` | Prefill qua GET; cập nhật qua POST + CSRF |
| `request_demo.php` | Quan sát GET, POST, REQUEST và request method |
| `preference.php`, `logout.php` | Các thao tác POST có CSRF |
| `assets/style.css` | Giao diện responsive light/dark |

### 1.1 Kiểm thử lại Instruction

| ID | Thao tác | Kết quả mong đợi | Kết quả thực tế / evidence |
|---|---|---|---|
| TC01 | `GET index.php?q=PHP` | Có PHP Web Essentials trong kết quả | **PASS** — `screenshots/E02-get-search.png` |
| TC02 | Lọc `category=AI` | Chỉ hiện workshop AI | Chưa kiểm tra trong lần chạy này. |
| TC03 | POST booking hợp lệ, quantity 2 | Dashboard có booking và tổng tiền đúng | **PASS** — 900.000 VND; `screenshots/E05-dashboard-booked.png` |
| TC04 | POST email sai | Hiện lỗi; không tạo booking | **PASS** — email sai và tên trống đều báo lỗi; `screenshots/E04-validation-errors.png` |
| TC05 | POST quantity 0 hoặc 5 | Bị từ chối; không tạo booking | **PASS với quantity 0**; quantity 5 chưa kiểm tra — `screenshots/E04-validation-errors.png` |
| TC06 | POST workshop ID giả | Bị từ chối theo catalog server | Chưa kiểm tra trong lần chạy này. |
| TC07 | Refresh dashboard sau POST thành công | Không tạo bản ghi thứ hai | Chưa kiểm tra trong lần chạy này. |
| TC08 | Chọn theme dark rồi refresh | Theme được giữ bằng cookie | Chưa kiểm tra trong lần chạy này. |
| TC09 | POST thiếu/sai CSRF | HTTP 403; không đổi state | Chưa kiểm tra trong lần chạy này. |
| TC10 | Clear Session | Danh sách booking bị xóa | **PASS** — dashboard rỗng sau khi xóa; `screenshots/Evidence-dashboard-empty.png` |

Request Inspector dùng để so sánh `$_GET`, `$_POST`, `$_REQUEST` và `$_SERVER['REQUEST_METHOD']`. `$_REQUEST` có thể gộp nhiều nguồn tùy cấu hình PHP nên không dùng cho xử lý booking. GET phục vụ đọc/tìm kiếm; POST thường dùng gửi dữ liệu thay đổi trạng thái nhưng không tự mã hóa dữ liệu.

Validation phía server kiểm tra tên bắt buộc và 2–120 bytes, email, quantity nguyên 1–4, workshop ID có trong catalog và giới hạn seats demo. `normalize_text()` chuẩn hóa tên lúc nhận; `e()` escape dữ liệu khi xuất HTML. Session lưu booking cho phiên hiện tại; cookie theme là preference riêng và không bị xóa khi clear booking session.

### 1.2 Ảnh kiểm thử

Ảnh Catalog và GET search, Request Inspector GET/POST, lỗi validation, booking hợp lệ và dashboard rỗng được đặt ở mục 9. Ảnh thao tác theme và một số trường hợp validation khác chưa được ghi nhận trong lần chạy này.

## 2. View Booking Detail

Mỗi booking trên dashboard có liên kết `View Details` truyền `ref` đã URL-encode. `booking_detail.php` chỉ đọc `$_GET['ref']`, tìm booking bằng so khớp ref chính xác trong `$_SESSION['bookings']`, sau đó hiển thị ref, tên, email, workshop, quantity, unit fee và amount. Unit fee được lấy từ catalog theo `workshop_id` đã lưu ở server, không lấy từ query string.

Thiếu ref hoặc ref không tồn tại trả HTTP 404, không phát warning/notice và hiển thị “Booking not found” cùng đường quay về Dashboard. Tất cả nội dung text HTML dùng `e()`. Refresh trang detail không sửa session hay số lượng booking. Nút `Edit This Booking` truyền đúng ref sang form edit.

Ảnh dashboard và hai trạng thái detail (ref hợp lệ/không hợp lệ) nằm ở mục 9, E05-E06.

## 3. Edit Booking

GET `booking_edit.php?ref=...` chỉ tải bản ghi trong session và điền sẵn Full Name, Email, Tickets. Form không cho sửa ref, workshop ID hoặc đơn giá. Khi nhận POST, server kiểm tra method và CSRF trước, lấy `workshop_id` từ booking hiện tại, tái sử dụng `validate_booking()`, rồi chỉ cập nhật đúng phần tử đã tìm theo ref.

Nếu validation thất bại, lỗi hiển thị cạnh trường và input đã gửi được giữ lại; booking trong session không thay đổi. Nếu hợp lệ, server tính lại `amount = catalog fee * validated quantity`, đặt flash message và redirect HTTP 303 tới Dashboard. POST giả mạo `price`, `amount` hoặc `workshop_id` không được dùng. Ref không tồn tại không tạo booking mới hay sửa booking khác.

Ảnh edit prefill, cập nhật hợp lệ và validation email/quantity nằm ở mục 9, E07-E08. CSRF sai và chỉnh sửa hai booking song song chưa được kiểm tra.

## 4. Ma trận kiểm thử chức năng mới

| ID | Thao tác | Kết quả mong đợi | Kết quả thực tế / evidence |
|---|---|---|---|
| T01 | Xem ref hợp lệ | Hiển thị đúng booking | **PASS** — `screenshots/E06-detail-valid.png` |
| T02 | Xem ref thiếu/không tồn tại | 404, báo not found, không warning | **PASS** — trả 404; `screenshots/E06-detail-not-found.png` |
| T03 | Đổi quantity 2 thành 3 | Chỉ đúng booking đổi; amount tính lại | **PASS** — amount đổi từ 900.000 lên 1.350.000 VND; `screenshots/E07-edit-updated.png` |
| T04 | Sửa email sai | Báo lỗi; session không đổi | PASS — báo email không hợp lệ và quantity ngoài giới hạn; `screenshots/E08-edit-validation-errors.png` |
| T05 | Gửi quantity 0, 5, 1.5 | Cả ba trường hợp bị từ chối | Chỉ quantity 0 đã kiểm tra; 5 và 1.5 chưa kiểm tra. |
| T06 | POST thiếu/sai CSRF | HTTP 403; session không đổi | Chưa kiểm tra trong lần chạy này. |
| T07 | Refresh sau update thành công | Không gửi lại POST | Chưa kiểm tra trong lần chạy này. |
| T08 | Có hai booking, sửa một booking | Booking còn lại giữ nguyên | Chưa kiểm tra trong lần chạy này. |
| T09 | Mở detail ở browser private | Không thấy session browser ban đầu | Chưa kiểm tra trong lần chạy này. |

## 5. Evidence đã thu thập

| ID | Bằng chứng | Ảnh/kết quả |
|---|---|---|
| E01 | Project tree and Catalog | `screenshots/E10-github-repo.png`, Catalog capture |
| E02-E03 | Search, dashboard, Request Inspector, detail lookup | `screenshots/E02-get-search.png`, E03 request captures, E06 detail captures |
| E04-E07 | Edit prefill, booking and amount recalculation | E05 and E07 captures |
| E08 | Invalid edit input | `screenshots/E08-edit-validation-errors.png` |
| E09 | Test matrices | Tables in sections 1.1 and 4; untested cases are labeled accordingly |
| E10 | Public repository and commit history | `screenshots/E10-github-repo.png`, `screenshots/E10-github-commits.png` |

## 6. Problem Solving

### 6.1 Người dùng sửa ref thủ công
Xem ref là dữ liệu không tin cậy: kiểm tra kiểu string, tìm bằng so sánh chính xác với trường `ref`, nếu không tìm thấy thì trả 404 và thông báo an toàn. Không dùng index mảng làm ref vì index có thể thay đổi khi xóa/sắp xếp bản ghi và không phải định danh ổn định. Kiểm thử ref hợp lệ, thiếu và giả.

### 6.2 Request giả mạo giá/workshop
Không tin `price`, `amount` hay `workshop_id` từ form edit. Giữ workshop ID đã lưu, lấy phí từ `data/workshops.php`, validate quantity rồi tính lại amount ở server. Kiểm thử POST có thêm giá giả và workshop ID khác; dữ liệu gốc phải được giữ nguyên.

### 6.3 Hai tab cùng sửa một booking
Với session hiện tại, tab lưu sau có thể ghi đè dữ liệu tab trước (last-write-wins). Có thể thêm trường version/updated-at để từ chối form cũ. Hệ thống thực tế nên lưu DB và dùng optimistic locking/transaction. Kiểm thử mở hai tab, lưu tab một rồi submit dữ liệu cũ ở tab hai.

### 6.4 Độ dài tên Unicode
`strlen()` tính byte, không tính ký tự hiển thị; ký tự tiếng Việt UTF-8 thường chiếm nhiều byte. Nếu luật chuyển thành số ký tự, kiểm tra UTF-8 hợp lệ và dùng `mb_strlen($name, 'UTF-8')` với extension `mbstring` hoặc giải pháp Unicode tương đương. Kiểm thử tên có dấu ở sát giới hạn.

### 6.5 Email và quantity cùng sai
Nên thu thập tất cả lỗi độc lập trong một lượt để người dùng sửa cùng lúc. Giữ lại input hợp lệ về kiểu dữ liệu để render lại, chỉ cập nhật session khi toàn bộ validation thành công. Kiểm thử email sai và quantity sai trong cùng POST.

### 6.6 POST thiếu CSRF
CSRF có thể khiến browser đang có session gửi thay đổi ngoài ý muốn từ site khác. Kiểm tra token POST với token session bằng `hash_equals()` trước khi xử lý. Không sửa dữ liệu bằng GET vì link, crawler hoặc preview có thể tự kích hoạt request đọc. Thử token thiếu/sai và xác nhận session không đổi.

### 6.7 Session hết hạn/đã clear
Ref cũ không còn tìm thấy khi session hết hạn hoặc bị xóa. Trả not found/phiên đã hết hạn, cung cấp link về Catalog/Dashboard và không dựng lại booking từ dữ liệu client. Kiểm thử clear session rồi mở URL edit cũ.

### 6.8 Amount không tính lại
Luồng tin cậy: catalog cung cấp fee; booking lưu workshop ID, quantity và amount server tính; Dashboard đọc dữ liệu session. Khi edit, tìm đúng phần tử và gán `amount = fee trong catalog * quantity đã validate`. Kiểm tra cả detail và Dashboard sau khi đổi số vé.

### 6.9 Redirect sau khi đã output
`header()` cần chạy trước body response. Nạp bootstrap trước HTML, xử lý POST/validation trước render, dùng `redirect_to()` để gửi 303 rồi `exit`. Kiểm thử không có “headers already sent” và refresh không submit lại.

### 6.10 Cookie khác Session
Theme còn sau Clear Session là đúng: bookings ở server trong session, theme là cookie preference riêng. Logout xóa session cookie nhưng không xóa cookie theme. Kiểm thử clear session rồi refresh Catalog.

## 7. Interview Questions

### 7.1 PHP / HTTP / Security
1. **GET và POST:** GET truyền tham số thường thấy trên URL và phù hợp để đọc/tìm kiếm; POST gửi dữ liệu trong request body, thường dùng cho thay đổi. Cả hai không tự mã hóa dữ liệu.
2. **POST có an toàn không?** Không tự bảo mật; dữ liệu vẫn có thể bị đọc nếu không dùng HTTPS. Cần HTTPS và validation/CSRF phù hợp.
3. **`$_GET`, `$_POST`, `$_REQUEST`:** GET là query string; POST là form body; REQUEST có thể gộp GET/POST/COOKIE tùy cấu hình. Nên dùng đúng nguồn dữ liệu để tránh mơ hồ.
4. **`REQUEST_METHOD`:** Cho biết method HTTP để route giới hạn GET/POST và tách render khỏi thao tác thay đổi.
5. **Client-side/server-side validation:** Kiểm tra trình duyệt tiện cho UX nhưng có thể bypass; kiểm tra server là bắt buộc và có tính quyết định.
6. **`filter_var`:** `FILTER_VALIDATE_EMAIL` kiểm tra cấu trúc email; `FILTER_VALIDATE_INT` kiểm tra dạng số nguyên. Range và quy tắc nghiệp vụ cần kiểm tra riêng.
7. **`normalize_text()` và `e()`:** Normalize dữ liệu lúc nhận; `e()` escape khi xuất HTML. Hai bước khác mục đích và thời điểm.
8. **`htmlspecialchars`:** `ENT_QUOTES` mã hóa cả nháy đơn/kép; UTF-8 xác định encoding để ký tự đặc biệt được render an toàn trong HTML.
9. **`session_start()`:** Gọi trước output để PHP đọc/gửi session cookie và header.
10. **Session và session ID:** `$_SESSION` chứa state phía server; cookie session ID giúp PHP liên kết request tiếp theo với state đó.
11. **CSRF và `hash_equals()`:** Token gắn với session giúp xác nhận form được phát cho session đó; `hash_equals()` so sánh chuỗi theo cách hạn chế rò rỉ thời gian.
12. **POST/Redirect/GET và 303:** 303 yêu cầu trình duyệt GET trang đích sau POST, tránh gửi lại form khi refresh.
13. **Cookie theme và booking session:** Cookie lưu preference phía browser, có hạn dùng; booking là state server-side gắn session và có thể xóa độc lập.
14. **Không tin total/price:** Client có thể sửa request/hidden field; server phải lấy giá từ catalog tin cậy và nhân với quantity đã validate.
15. **`__DIR__`, `require`, `require_once`:** `__DIR__` tạo đường dẫn dựa trên thư mục file hiện tại; require nạp dependency và báo lỗi nếu thiếu; require_once tránh nạp trùng.

### 7.2 Code Reading & Fixing
**C1.** `$_SESSION['bookings'][$ref]` coi ref là array key và gây lỗi khi không có key. Kiểm tra ref là string, duyệt booking tìm `ref` trùng chính xác bằng `find_booking_index_by_ref()`, rồi xử lý trường hợp trả về `null`.

**C2.** `$_POST['total']` do client kiểm soát nên có thể bị sửa. Lấy workshop ID đã lưu, tra fee từ catalog, validate quantity, rồi tính `$workshops[$workshopId]['fee'] * $quantity`.

**C3.** GET có thể bị kích hoạt ngoài ý muốn và không phù hợp để thay đổi state. GET chỉ render form; POST kiểm CSRF và dữ liệu, cập nhật server rồi redirect 303.

**C4.** Không echo trực tiếp dữ liệu form. Dùng `echo e($_POST['full_name'] ?? '');` để encode ký tự đặc biệt và quote trong ngữ cảnh HTML.

**C5.** Redirect sau output có thể không gửi được header; không `exit` thì code cũ tiếp tục render. Dùng `header('Location: dashboard.php', true, 303); exit;` sau khi xử lý POST thành công.

## 8. GitHub, kết luận và hoàn tất nộp bài

- Link repository: https://github.com/nmquys/PHP-Lab02
- README hướng dẫn chạy: có trong repository; xác nhận trên PHP tương thích.
- Ảnh repository và commit history thật: xem E10 trong mục 9.
- Giới hạn: dữ liệu chỉ ở PHP Session, không có database/login thật, không chia sẻ tồn kho giữa browser và chưa xử lý concurrency.
- Tên PDF: `22110179_NguyenMinhQuy_PHP-Lab02.pdf`.
- Email theo Requirement: `tuantran261083course@gmail.com`; tiêu đề `22110179_NguyenMinhQuy_PHP-Lab02`; hạn nộp ghi trong đề là 05/11/2026.

Các trường hợp chưa chạy được ghi rõ là chưa kiểm tra trong bảng kết quả; báo cáo không gán PASS cho các trường hợp đó.

## 9. Run Log and Captured Evidence

**Run date:** 2026-11-05. **Environment:** XAMPP/Apache, browser at `127.0.0.1/PHPLab02`. Test bookings were created in an isolated browser session and cleared after the run.

**Git log:** `0bf26de first commit` (initial README), `478eb8c Add PHPLab02 workshop booking portal` (PHP source, `assets/`, `data/`, `lib/`, and README only), and `edcc5e2 Merge initial GitHub commit`. The source commit and merge are confirmed on GitHub `master`; PDF, report, screenshots, and instruction documents were excluded from the source commit. `screenshots/E10-github-commits.png` is the actual GitHub commit-history capture. `screenshots/E10-git-log.png` is rendered from the actual local `git log` output for readable hashes.

**Observed results:** GET search returned the PHP workshop; Request Inspector displayed GET and POST values; server validation rejected invalid booking and edit forms; a valid 2-ticket booking totaled 900,000 VND; valid and invalid detail references behaved as expected; editing quantity from 2 to 3 recalculated the amount to 1,350,000 VND; Clear Session left the dashboard empty; GitHub `master` shows the source commit and project files. Other matrix cases remain unverified.

### E02 — GET Search
![GET search result](screenshots/E02-get-search.png)

### E03 — Request Inspector
![GET request](screenshots/E03-request-get.png)
![POST request](screenshots/E03-request-post.png)

### E04-E05 — Validation and Booking
![Server-side validation errors](screenshots/E04-validation-errors.png)
![Successful booking](screenshots/E05-dashboard-booked.png)

### E06 — Booking Detail
![Valid booking detail](screenshots/E06-detail-valid.png)
![Unknown reference returns not found](screenshots/E06-detail-not-found.png)

### E07 — Edit Booking
![Edit form prefilled from session booking](screenshots/E07-edit-prefill.png)
![Updated booking amount](screenshots/E07-edit-updated.png)

### E08 — Invalid Edit
![Edit form validation errors](screenshots/E08-edit-validation-errors.png)

### TC10 — Cleared Session
![Dashboard after the test session was cleared](screenshots/Evidence-dashboard-empty.png)

### E10 — Git History
![Local Git history rendered from the actual git log output](screenshots/E10-git-log.png)
![Public GitHub repository and source files](screenshots/E10-github-repo.png)
![GitHub commit history](screenshots/E10-github-commits.png)