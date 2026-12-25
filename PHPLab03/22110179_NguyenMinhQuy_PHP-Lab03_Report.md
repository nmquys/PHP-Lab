# PHPLab03 — CRUD PDO and Authentication

**Sinh viên:** Nguyễn Minh Quý  
**MSSV:** 22110179  
**GitHub:** https://github.com/nmquys/PHP-Lab03  
**Ngày lập báo cáo:** 25/12/2026

> **Trạng thái minh chứng:** XAMPP đang chạy; source FoundIt và MiniShop đã được copy vào `htdocs`; hai trang chủ và hai `db_test.php` mở được. Đã chụp ảnh XAMPP, phpMyAdmin, listing/detail FoundIt, injection search, MiniShop listing/PDO, và repository GitHub. Các ca upload, cookie/session, CSRF và một số quyền chưa được chạy; các ô còn ghi “chưa xác minh” không phải PASS.

### Danh mục URL evidence trên GitHub

Các link sau mở trực tiếp source tương ứng để đối chiếu code. Đây là **evidence mã nguồn**, không thay thế screenshot chạy ứng dụng hoặc test browser.

| Evidence | Source trên GitHub |
|---|---|
| Repository và lịch sử commit | [PHP-Lab03](https://github.com/nmquys/PHP-Lab03) · [commit history](https://github.com/nmquys/PHP-Lab03/commits/master/) |
| E01 — schema/database | [FoundIt schema](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/database/schema.sql) · [MiniShop schema](https://github.com/nmquys/PHP-Lab03/blob/master/minishop/database/schema.sql) |
| E02 — PDO | [foundit/lib/db.php](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/lib/db.php) |
| E03 — listing/search/paging | [foundit/index.php](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/index.php) |
| E04 — register/password hash | [foundit/register.php](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/register.php) |
| E05 — login/session/logout | [foundit/login.php](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/login.php) · [foundit/logout.php](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/logout.php) |
| E06/E09 — role, ownership, 403 | [foundit/lib/auth.php](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/lib/auth.php) · [foundit/item_edit.php](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/item_edit.php) |
| E07 — create/owner/validation | [foundit/item_create.php](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/item_create.php) |
| E08 — upload checks | [foundit/lib/upload.php](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/lib/upload.php) |
| CRUD/status/delete | [item edit](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/item_edit.php) · [status](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/item_status.php) · [delete](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/item_delete.php) |
| E10 — test matrix | Bảng test matrix trong report này; Actual/Result vẫn chờ chạy và chụp trên localhost. |
| E11 — PDF report/repository | [PDF report](https://github.com/nmquys/PHP-Lab03/blob/master/22110179_NguyenMinhQuy_PHP-Lab03.pdf) · [README](https://github.com/nmquys/PHP-Lab03/blob/master/README.md) |

**Giới hạn minh chứng:** XAMPP chạy PHP 8.2.4/MariaDB 10.4.28. FoundIt có 12 tin/3 users; MiniShop có 8 sản phẩm/2 users. Các ảnh browser đã được chụp sau khi deploy vào `htdocs`; cookie/session, upload failure và CSRF vẫn cần chụp riêng.

## 1. MiniShop — thực hiện lại Instruction

MiniShop là ứng dụng tham khảo CRUD sản phẩm sử dụng PDO, prepared statements, xác thực tài khoản, phân quyền admin và upload ảnh. Cấu trúc chính gồm `database/` (schema), `lib/` (PDO, auth, hàm dùng chung, upload), `partials/` (giao diện dùng lại), các endpoint PHP và `uploads/`.

### 1.1 Setup và kết nối

Import `minishop/database/schema.sql`, cấu hình MySQL trong `minishop/config.php`, rồi mở `db_test.php`. File cấu hình chứa thông tin môi trường và mật khẩu nên không đưa lên GitHub; dùng `config.example.php` làm mẫu.  
**Minh chứng:** XAMPP dashboard, MiniShop `db_test.php` (PDO connected, 8 sản phẩm, 2 users) và listing có phân trang được chụp bên dưới. Ảnh project tree trong VS Code vẫn cần bổ sung riêng.

![XAMPP dashboard đang chạy Apache/PHP cục bộ](./evidence-xampp-dashboard.png)

![MiniShop db_test.php xác nhận kết nối PDO với database minishop, 8 sản phẩm và 2 users](./evidence-minishop-db-test.png)

![MiniShop listing đang hiển thị sản phẩm và phân trang](./evidence-minishop-listing.png)

### 1.2 Tìm kiếm, SQL injection, authentication và authorization

Tìm kiếm dùng placeholder; chuỗi ` ' OR 1=1 -- ` được xem là dữ liệu tìm kiếm chứ không ghép thành cú pháp SQL. Đăng nhập dùng `password_verify`; đăng xuất POST và CSRF. Endpoint quản trị phải tự kiểm tra role ở server, không dựa vào việc ẩn nút trên giao diện.  
**Minh chứng:** [CHÈN ẢNH tìm kiếm chuột và chuỗi injection trả 0 kết quả] [CHÈN ẢNH hash $2y$] [CHÈN ẢNH user truy cập admin nhận 403] [CHÈN ẢNH CRUD và upload file giả bị từ chối]

## 2. FoundIt — thiết kế

FoundIt cho phép mọi người xem tin nhặt được; tài khoản đăng tin và chủ tin quản lý tin; admin quản lý mọi tin và vai trò người dùng. `users` lưu tài khoản/role/avatar; `items` lưu thông tin đồ vật, `user_id` tham chiếu người đăng, `status` là `open` hoặc `returned`, `photo` lưu tên ảnh đã kiểm tra. Danh mục được giới hạn trong whitelist code.

| Hành động | Khách | User | Chủ tin | Admin |
|---|---:|---:|---:|---:|
| Xem danh sách/chi tiết | Có | Có | Có | Có |
| Xem email người đăng | Không | Có | Có | Có |
| Tạo tin | Không | Có | Có | Có |
| Sửa/xóa/đổi trạng thái | Không | Không | Tin của mình | Mọi tin |
| Đổi role | Không | Không | Không | Có, trừ chính mình |

**Minh chứng:** [schema FoundIt trên GitHub](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/database/schema.sql). Ảnh phpMyAdmin bên dưới xác nhận database thực tế đang có hai bảng `items` và `users`.

![Evidence E01 — FoundIt database trong phpMyAdmin, gồm bảng items và users](./evidence-foundit-phpmyadmin.png)

![FoundIt db_test.php xác nhận kết nối PDO với database foundit, 12 tin và 3 users](./evidence-foundit-db-test.png)

## 3. Database, listing và detail

Kết nối trong `foundit/lib/db.php` dùng DSN có `charset=utf8mb4`, `PDO::ERRMODE_EXCEPTION` và `PDO::FETCH_ASSOC`; lỗi kết nối không nên hiển thị thông tin nhạy cảm cho người dùng. Trong `index.php`, từ khóa tìm trên title/location bằng placeholder; category, status và sort là định danh/giá trị giới hạn bằng whitelist vì placeholder không thể thay thế tên cột hoặc từ khóa SQL. LIMIT/OFFSET được bind kiểu số nguyên. Detail JOIN thông tin người đăng; email chỉ hiển thị khi đã đăng nhập; ID sai/không tồn tại trả 404.

**Minh chứng:** [PDO source](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/lib/db.php) · [listing source](https://github.com/nmquys/PHP-Lab03/blob/master/foundit/index.php). Browser screenshots: listing mặc định 8 tin/trang, guest detail không hiện email, và tìm injection chuỗi `' OR 1=1 --` trả 0 kết quả.

![FoundIt listing mặc định hiển thị 8 tin open và nút phân trang](./evidence-foundit-listing.png)

![FoundIt detail khi chưa đăng nhập — email được ẩn](./evidence-foundit-detail-guest.png)

![Tìm kiếm chuỗi SQL injection trả 0 tin, không làm lộ toàn bộ dữ liệu](./evidence-foundit-injection.png)

## 4. Authentication và ownership

Đăng ký kiểm tra dữ liệu, kiểm tra username/email trùng và lưu `password_hash()`; UNIQUE ở DB là lớp bảo vệ cuối cùng khi hai request đăng ký đồng thời. Đăng nhập truy vấn username bằng prepared statement, xác minh bằng `password_verify()` và gọi `session_regenerate_id(true)`. Logout là POST + CSRF, hủy session và cookie. `can_manage_item()` cho phép admin hoặc chủ có `user_id` trùng session; endpoint kiểm tra quyền ở server trước khi xử lý. Khách chưa đăng nhập được redirect đến login; user đã đăng nhập nhưng không có quyền nhận 403; ID không tồn tại nhận 404.

**Minh chứng:** [CHÈN ẢNH register + password hash trong DB] [CHÈN ẢNH cookie PHPSESSID trước/sau đăng nhập] [CHÈN ẢNH user B truy cập tin A nhận 403]

## 5. CRUD và upload

Khi tạo tin, `user_id` luôn lấy từ session, không lấy từ form. Thứ tự xử lý là xác thực/CSRF → validate trường → kiểm tra và lưu upload → INSERT → redirect (PRG); nếu INSERT thất bại cần dọn file vừa lưu. Ảnh tạo mới là bắt buộc, giới hạn 2 MB, kiểm tra upload error, MIME thật bằng `finfo`, whitelist JPG/PNG/WEBP, tên lưu ngẫu nhiên từ `random_bytes` và đặt trong `uploads/items/`. Không tin `$_FILES['type']` hoặc tên gốc. Khi thay ảnh/xóa tin cần dọn file cũ. Delete/status chỉ POST + CSRF; ownership được kiểm tra cả khi gọi trực tiếp URL/request.

**Minh chứng:** [CHÈN ẢNH form tạo/sửa] [CHÈN ẢNH upload ảnh hợp lệ] [CHÈN ẢNH từ chối `fake-image.jpg`/shell.jpg] [CHÈN ẢNH status returned và file cũ đã được dọn]

## 6. Test Matrix

Chỉ đánh dấu PASS cho ca đã mở trên localhost; các ca còn lại ghi rõ chưa xác minh.

| ID | Expected | Actual / Result / Evidence |
|---|---|---|
| T01 | Khách thấy tin open; phân trang 8 tin | PASS — listing có 8 tin trang 1, link trang 2; [ảnh](./evidence-foundit-listing.png) |
| T02 | electronics + mọi trạng thái | Chưa xác minh — [ảnh] |
| T03 | Chuỗi `' OR 1=1 --` trả 0 tin | PASS — localhost hiện “0 tin khớp”; [ảnh](./evidence-foundit-injection.png) |
| T04 | category/status lạ bị bỏ qua, không lỗi SQL | Chưa xác minh — [ảnh] |
| T05 | ID 999 và `abc` trả 404, không warning | PARTIAL — `id=abc` trả HTTP 404; `id=999` chưa kiểm tra |
| T06 | Khách vào create bị chuyển login | Chưa xác minh — [ảnh] |
| T07 | Title ngắn/ngày tương lai/danh mục thiếu bị báo lỗi, không INSERT | Chưa xác minh — [ảnh] |
| T08 | Thiếu ảnh/file giả/file >2 MB bị từ chối | Chưa xác minh — [ảnh] |
| T09 | Giả mạo `user_id=1` không đổi chủ tin | Chưa xác minh — [ảnh] |
| T10 | User B GET edit tin A nhận 403 | PASS — đăng nhập `lan`, GET tin #1 của `student` trả HTTP 403; body rỗng trong browser tool |
| T11 | User B POST delete/status tin A nhận 403, dữ liệu giữ nguyên | Chưa xác minh — [ảnh] |
| T12 | GET delete/status 405; POST thiếu CSRF 403 | Chưa xác minh — [ảnh] |
| T13 | Chủ đánh dấu returned; badge hiện và tin rời listing mặc định | Chưa xác minh — [ảnh] |
| T14 | Admin xóa tin user khác; ảnh bị xóa | Chưa xác minh — [ảnh] |
| T15 | User thường vào admin_users nhận 403 | Chưa xác minh — [ảnh] |
| T16 | Register gửi `role=admin` vẫn tạo user thường | Chưa xác minh — [ảnh] |

## 7. Problem Solving

### 7.1 IDOR khi sửa tin người khác
Đây là IDOR: ID trên URL có thể bị thay. Trong `item_edit.php` và các endpoint quản lý, lấy item từ DB rồi kiểm tra `can_manage_item()` trước khi đọc/ghi dữ liệu; trả 403 nếu tồn tại nhưng không thuộc quyền. Kiểm thử bằng user B mở URL của tin A.

### 7.2 Giả mạo `user_id`
Không dùng `user_id` từ POST; dùng ID user đã xác thực trong session làm nguồn sự thật. Kiểm thử gửi thêm field giả và xác nhận tin thuộc người đăng nhập.

### 7.3 File PHP giả ảnh
Nếu server thực thi PHP trong thư mục upload thì có thể dẫn đến thực thi mã từ xa. Chặn bằng năm cửa: kiểm tra `UPLOAD_ERR_OK`; giới hạn size; phát hiện MIME bằng `finfo`; whitelist MIME/đuôi tương ứng; tên ngẫu nhiên và thư mục upload không cho thực thi script. `$_FILES['type']` và tên gốc do client kiểm soát. Thử file PHP đổi đuôi `.jpg`, xác nhận bị từ chối và không có file lưu.

### 7.4 Hạ quyền admin đang đăng nhập
Nếu role chỉ lưu trong session, quyền cũ tồn tại đến logout. `require_role()` có thể truy vấn role hiện tại theo user ID mỗi request quản trị, hoặc dùng cache/session TTL ngắn nếu tải lớn. SELECT mỗi request tăng một round-trip nhưng đơn giản và nhất quán. Kiểm thử hạ role trong session khác rồi gọi lại endpoint admin.

### 7.5 Tìm “Ví” khớp “Thư viện”
Collation accent/case-insensitive làm LIKE không phân biệt dấu và hoa thường; chuỗi `Ví` có thể khớp chuỗi con `vi`. Đây hữu ích cho tìm kiếm thân thiện, nhưng sai nếu cần tìm đúng dấu. Có thể dùng collation accent-sensitive phù hợp hoặc chuẩn hóa dữ liệu/tìm kiếm theo yêu cầu; kiểm thử với cặp “Ví”/“Thư viện”.

### 7.6 File mồ côi
Không xóa DB trước mà quên ảnh. Với thao tác tạo: validate → lưu file → INSERT; nếu INSERT lỗi thì xóa file vừa lưu. Với xóa tin: đọc tên file, xóa row thành công rồi xóa file (hoặc dùng transaction/outbox khi cần độ tin cậy cao). Thêm job/script đối chiếu file với DB để dọn orphan định kỳ; không xóa file đang được tham chiếu.

### 7.7 Hai đăng ký cùng username
UNIQUE constraint trong DB phân xử race condition; SELECT kiểm tra trước chỉ cải thiện thông báo. Bắt `PDOException`, nhận diện SQLSTATE `23000` (và constraint liên quan), trả thông báo trùng username/email; không hiển thị SQL/error thô. Kiểm thử hai request đồng thời: chỉ một insert thành công.

### 7.8 Brute force login
Giới hạn theo username và IP bằng bảng `login_attempts` hoặc cache: đếm trong cửa sổ thời gian, tăng delay/khóa tạm, reset sau login thành công. Đặt logic tại `login.php` hoặc service auth, log có kiểm soát và không tiết lộ username có tồn tại. Kiểm thử nhiều lần sai và xác nhận khóa tạm, sau thời gian có thể thử lại.

### 7.9 50.000 tin
`COUNT(*)` mỗi filter và OFFSET lớn có thể tốn thời gian; `INDEX(status, category, found_date)` hoặc index riêng cần chọn theo truy vấn thực và xem `EXPLAIN`. `LIKE '%x%'` có wildcard đầu nên B-tree thường không dùng để seek; cân nhắc FULLTEXT/search engine. Với trang sâu dùng keyset pagination thay OFFSET. Đo bằng dataset đại diện và execution plan.

### 7.10 Lộ lỗi PDO
Message có thể lộ SQL, tên schema/table/cột, đường dẫn, cấu hình hoặc dữ liệu. Ghi chi tiết vào log phía server; người dùng nhận thông báo chung và mã tham chiếu. Ví dụ: `error_log((string)$e); http_response_code(500); exit('Đã xảy ra lỗi. Vui lòng thử lại.');` Không echo `$e->getMessage()` ra browser.

## 8. Interview Questions

1. **PDO và mysqli:** PDO hỗ trợ nhiều driver với API thống nhất; mysqli chỉ cho MySQL. Bài dùng PDO để học abstraction và prepared statement.
2. **DSN:** Driver, host, database, port và charset. `utf8mb4` hỗ trợ đầy đủ Unicode, kể cả emoji.
3. **ERRMODE_EXCEPTION/FETCH_ASSOC:** lỗi DB ném exception để xử lý tập trung; fetch trả mảng associative thay vì cả numeric keys.
4. **query/exec/prepare:** query cho SQL không có dữ liệu ngoài; exec cho lệnh không cần result set; prepare cho mọi input động.
5. **Prepared statement:** tách cấu trúc SQL khỏi giá trị bind; không bind identifier, keyword hay hướng sort, nên các phần đó cần whitelist.
6. **fetch/fetchAll/fetchColumn/rowCount/lastInsertId:** một row/nhiều row/giá trị đơn/số row tác động/ID auto-increment mới. `rowCount()` SELECT không portable.
7. **Mật khẩu:** plaintext/md5 yếu và dễ dò; `password_hash` tạo chuỗi chứa thuật toán, cost và salt/derived hash (format phụ thuộc thuật toán).
8. **Không hash rồi so sánh:** hàm có salt ngẫu nhiên nên hash mới khác; dùng `password_verify()` để xác minh.
9. **Session:** server lưu state; cookie `PHPSESSID` thường chỉ mang session identifier, không chứa trực tiếp password hay toàn bộ session data.
10. **Session fixation:** kẻ tấn công ép nạn nhân dùng ID session đã biết; regenerate ID sau login vô hiệu ID cũ.
11. **AuthN/AuthZ:** xác thực là ai; phân quyền là được làm gì. Khách → redirect login; đã đăng nhập nhưng không quyền → 403; resource không tồn tại → 404.
12. **RBAC/ownership:** RBAC dựa role (admin/user); ownership dựa quan hệ user-item. Có thể cần đồng thời cả hai điều kiện.
13. **POST + CSRF:** GET có thể bị trigger qua link/image/prefetch và không nên thay đổi trạng thái; POST vẫn cần CSRF token để chứng minh ý định từ form hợp lệ.
14. **$_FILES:** `error`, `tmp_name`, `size` là thông tin cần kiểm tra nhưng vẫn phải xác thực server-side; `type` và `name` không đáng tin vì do client gửi.
15. **Upload limits:** form cần `multipart/form-data`; `upload_max_filesize` giới hạn từng file; `post_max_size` giới hạn cả request và phải lớn hơn file cộng overhead.

### Code Reading / Fixing

**C1 — SQL injection:**
```php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(404); exit; }
$stmt = $pdo->prepare('SELECT * FROM items WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();
```

**C2 — md5 và so sánh sai:**
```php
if ($user && password_verify($pw, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
}
```
Đăng ký phải tạo hash bằng `password_hash()`; không thể so hash mới vì salt.

**C3 — upload thiếu kiểm tra:**
```php
function storePhoto(array $f): string {
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('Upload lỗi');
    if ($f['size'] > 2 * 1024 * 1024 || !is_uploaded_file($f['tmp_name'])) throw new RuntimeException('File không hợp lệ');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $types = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    if (!isset($types[$mime])) throw new RuntimeException('Chỉ nhận JPG, PNG, WEBP');
    $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/items/' . $name)) throw new RuntimeException('Không lưu được ảnh');
    return $name;
}
```
Năm cửa: error, size, file upload thật, MIME whitelist, tên ngẫu nhiên/đích an toàn. Cần tạo directory và xử lý dọn file nếu DB insert lỗi.

**C4 — delete an toàn:**
```php
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit; }
verify_csrf();
$item = find_item_or_404($pdo, (int)($_POST['id'] ?? 0));
require_can_manage_item(current_user(), $item); // 403 nếu không phải owner/admin
$stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
$stmt->execute([(int)$item['id']]);
if ($stmt->rowCount() === 1) delete_item_photo($item['photo']);
redirect_to('index.php');
```

**C5 — ORDER BY không bind được:**
```php
$sorts = ['date' => 'found_date', 'title' => 'title'];
$sort = $sorts[$_GET['sort'] ?? 'date'] ?? 'found_date';
$stmt = $pdo->prepare("SELECT * FROM items ORDER BY $sort DESC LIMIT :limit");
$stmt->bindValue(':limit', 8, PDO::PARAM_INT);
$stmt->execute();
```
Chỉ nội suy giá trị đã chọn từ whitelist; mọi giá trị người dùng khác vẫn bind.

**C6 — thông báo dò tài khoản và session fixation:** hai nhánh lỗi tiết lộ username tồn tại; login thành công không regenerate session ID. Dùng cùng thông báo lỗi cho username/password sai và gọi `session_regenerate_id(true)` trước khi thiết lập session đăng nhập.

## 9. GitHub và kết luận

**Repository:** [https://github.com/nmquys/PHP-Lab03](https://github.com/nmquys/PHP-Lab03) · [commit history](https://github.com/nmquys/PHP-Lab03/commits/master/). README có hướng dẫn cài đặt; `config.php` bị loại khỏi Git. Các điểm học được: prepared statements, authentication/authorization, ownership, CSRF, session security và upload validation. Các ca test và ảnh giao diện app vẫn chờ chạy sau khi deploy vào `htdocs`.

**Minh chứng cuối:** Ảnh chụp repository public trên GitHub bên dưới, hiển thị PDF report và commit mới nhất.

![Evidence E11 — GitHub repository PHP-Lab03, report và commit history](./evidence-github-repository.png)
