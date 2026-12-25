# PHPLab04 — OOP MVC and Routing

**MSSV:** 22110179

**Lớp:** Chưa cập nhật

**GitHub repository:** [nmquys/PHP-Lab (nhánh PHPLab04)](https://github.com/nmquys/PHP-Lab/tree/PHPLab04)
**Môi trường:** PHP 8.3, MariaDB 10.11, Brave Browser. Ứng dụng được kiểm tra bằng PHP built-in server; phần kiểm tra riêng trên XAMPP/Apache chưa thực hiện.

## 1. Phạm vi triển khai

Bài gồm MiniShop MVC theo Instruction và ClubHub theo Requirement. MiniShop source nằm tại `../minishop-mvc/`; ClubHub nằm tại `../clubhub/`. Web root của từng ứng dụng là `public/`, URL đi qua front controller, route tách biệt controller/model/view. ClubHub dùng entity `Event`, model PDO, interface `TicketPricing` và các implementation Standard/EarlyBird/Group. Các thao tác ghi yêu cầu CSRF; đăng ký dùng transaction và khóa row sự kiện.

## 2. Kiến trúc và giải thích code

- `public/index.php` khởi tạo autoload, session và Router; cấu hình Apache hướng request về front controller. Chỉ `public/` được expose.
- `Router` ánh xạ `{id}` thành capture regex, gọi controller theo method. Route cụ thể như `/events/create` phải đứng trước `/events/{id}`; URL khớp path nhưng sai method trả 405 và `Allow`.
- `Controller`/`Model` là lớp abstract. Controller điều phối, Model giữ SQL prepared statements; View chỉ render dữ liệu đã escape.
- `Database::connection()` dùng static PDO dùng chung trong request thay vì tạo kết nối cho mỗi model.
- `Event` đóng gói dữ liệu trong property private; setter/entity validation chặn giá trị sai, `DateTimeImmutable` giữ thời gian bất biến.
- `TicketPricing` khai báo `code`, `label`, `isAvailable`, `price`. `Tickets` cung cấp danh sách implementation; controller/view không cần nhánh if theo mã vé.
- `RegistrationModel::register()` khóa event bằng `SELECT … FOR UPDATE`, kiểm tra trạng thái/chỗ/duplicate/loại vé, lưu `price_paid` trong transaction. Unique `(event_id,user_id)` là lớp bảo vệ duplicate cuối cùng.

### Thiết kế ClubHub

**Schema:** `users` giữ tài khoản/role; `events` giữ nội dung, thời gian, capacity, giá và `created_by`; `registrations` nối user với event, lưu `pricing` và snapshot `price_paid`. `username`/`email` unique; `(event_id,user_id)` unique; FK event/user ngăn dữ liệu mồ côi. Xoá event có registration bị application chặn; user bị xoá thì `created_by` set null.

**Luồng lớp:** `public/index.php → Router → Controller → Model/Entity/Service → View`. `Controller` và `Model` là abstract; `EventController`/`RegistrationController` gọi `EventModel`/`RegistrationModel`; `TicketPricing` có `StandardPricing`, `EarlyBirdPricing`, `GroupPricing`, được đăng ký qua `Tickets`. PDO singleton nằm ở `Database`.

**Phân quyền:** guest xem trang chủ/danh sách/chi tiết và login/register; user đăng ký, xem/huỷ lượt của chính mình; admin CRUD event, upload ảnh và xem attendees/doanh thu. Mọi thao tác ghi dùng POST + CSRF; quyền được kiểm tra ở server, không chỉ dựa vào nút ẩn trong view.

Phần minh chứng mã nguồn tập trung vào front controller và thứ tự route (E01–E02), entity `Event` và validation (E03), lớp nền `Controller`/`Model` (E04), kết nối PDO dùng chung (E05), các loại vé và đa hình (E06), transaction đăng ký (E07), kiểm tra quyền huỷ (E08), form lỗi (E09), trang lượt đăng ký và danh sách người tham gia (E10). Ảnh GitHub được bổ sung ở phần minh chứng bên dưới (E11).

## 3. Problem Solving — nguyên nhân, nơi sửa, kiểm tra

1. **2.1 `/events/create` bị nhầm id:** `Router::dispatch()` quét route theo thứ tự; `{id}` rộng có thể nhận `create`. Đặt route tĩnh trong `config/routes.php` trước route tham số; thêm ràng buộc numeric cho id nếu thiết kế Router hỗ trợ. Kiểm tra GET create trả form (admin) và `/events/999` trả 404.
2. **2.2 Controller béo:** `EventController::index()` không nên query SQL, ghép HTML hay tính giá. SQL chuyển `EventModel::search()`, HTML chuyển `app/views/events/index.php`, giá chuyển `TicketPricing` implementations. Kiểm tra controller chỉ parse/whitelist query rồi gọi model và render.
3. **2.3 Property public:** `app/models/Event.php` dùng private properties + setters (capacity 1..1000, price 0..1.000.000), getters; `fromInput()` gom lỗi form. Kiểm tra `setCapacity(0)` ném InvalidArgumentException và form invalid trả 422.
4. **2.4 Tranh chỗ cuối:** `RegistrationModel::register()` transaction, lock event `FOR UPDATE`, count/check/insert/commit; unique `(event_id,user_id)` bảo vệ trùng đăng ký một user. Đã chạy hai PHP process đồng thời với capacity=1: một đăng ký được nhận, một bị từ chối, tổng count=1; dữ liệu thử được dọn.
5. **2.5 Vé thành viên miễn phí:** cách nhánh elseif đòi sửa controller/view/model; cách đa hình thêm `MemberPricing.php` implements TicketPricing + đăng ký một entry trong `Tickets::all()`. Thêm class đóng rộng với mở rộng, không sửa code tiêu thụ abstraction (Open/Closed). Test `isAvailable()` và `price()` qua Tickets.
6. **2.6 Giả mạo early ticket:** `RegistrationController::store()` chỉ nhận code từ `Tickets::find()`, còn `RegistrationModel::register()` kiểm tra lại `isAvailable()` trong transaction. DevTools có thể thêm input nhưng server vẫn từ chối vé không áp dụng; đã thử event còn 3 ngày.
7. **2.7 Thiếu root `.htaccess`:** Apache có thể không rewrite path đến front controller hoặc expose source. Bổ sung root rewrite/deny rules theo sample `.htaccess`, cấu hình document root `public/`; truy cập `/config/config.php` và `/database/schema.sql` phải không trả nội dung. Config route đã kiểm tra 404.
8. **2.8 Admin đổi giá sau đăng ký:** `RegistrationModel::register()` tính một lần rồi lưu `price_paid`; attendees và my-events dùng snapshot nên sửa `events.price` không đổi vé đã mua. Kiểm tra bằng đăng ký rồi đổi giá và so sánh lịch sử.
9. **2.9 Nút huỷ là GET:** GET có thể bị crawler/CSRF kích hoạt. View gửi POST form kèm CSRF tới `/registrations/{id}/cancel`; controller xác minh login, token, owner và event chưa diễn ra. Kiểm tra khác user 403, event quá giờ bị chặn, chủ hợp lệ được redirect 303.
10. **2.10 Mỗi Model tự `new PDO`:** tăng kết nối và chia transaction. `Database::connection()` static singleton trả cùng PDO trong request; các model kế thừa `Model` nhận kết nối ở constructor. Có thể xác minh hai model dùng cùng connection identity.

## 4. Interview Questions — trả lời đầy đủ

### 3.1 OOP / MVC / Routing fundamentals

- **Q01 — Class, object, `$this`:** Class là khuôn mô tả thuộc tính/hành vi; object là instance cụ thể. `$this` trỏ tới object hiện tại, ví dụ trong `Event::setPrice()` dùng `$this->price` để cập nhật chính Event đó.
- **Q02 — Visibility:** `public` truy cập mọi nơi, `protected` trong class và class con, `private` chỉ trong class khai báo. `Controller::view()` là `protected` để controller con có thể render view, còn code bên ngoài không gọi tùy tiện.
- **Q03 — Encapsulation:** Giấu trạng thái và chỉ cho thay đổi qua API kiểm tra invariant. `Event` private capacity/setter chặn 0 hoặc thấp hơn số đăng ký; property public cho phép trạng thái sai không qua validation.
- **Q04 — Constructor promotion:** `public function __construct(public readonly int $id) {}` tương đương khai báo property trong class rồi gán `$this->id = $id` trong constructor. `User` dùng promoted readonly identity fields.
- **Q05 — Inheritance/abstract:** Controller và Model gom hành vi chung; class con tái sử dụng `view()/redirect()/toId()` hoặc kết nối/CRUD. Dùng abstract class khi muốn chia sẻ implementation nhưng không cho khởi tạo lớp cơ sở trực tiếp.
- **Q06 — Static và binding:** Static thuộc class, không phụ thuộc instance; dùng cho Database singleton/Auth/Tickets. `self::` neo vào class khai báo, `static::` late static binding theo subclass — Model dùng `static::$table` để lớp con chọn bảng.
- **Q07 — Interface:** Interface là hợp đồng method; abstract class có thể chứa state/implementation chia sẻ. Một class PHP có thể `implements` nhiều interface.
- **Q08 — Polymorphism:** Nhiều implementation được gọi qua một kiểu chung. `Tickets::availableFor()` rồi view gọi `$ticket->price($event)` mà không cần biết Standard/EarlyBird/Group.
- **Q09 — Readonly:** PHP 8.1 readonly property chỉ gán một lần. User identity/role là snapshot phù hợp; Event cần setter có validation vì admin sửa dữ liệu sự kiện.
- **Q10 — Exception và form errors:** Setter/constructor ném `InvalidArgumentException` khi một invariant bị vi phạm. `Event::fromInput()` gom lỗi theo field để form trả 422 và hiển thị tất cả lỗi một lần; khi tạo object hợp lệ, setter vẫn là lớp bảo vệ cuối.
- **Q11 — MVC:** Model chứa truy vấn/lưu dữ liệu; View render dữ liệu và escape output; Controller đọc request, check auth/CSRF, gọi Model/service rồi chọn response. Không viết SQL trong View/controller và không dựng HTML trong Model.
- **Q12 — Front controller:** `public/index.php` là một entry point bootstrap/router. So với mỗi trang PHP riêng ở Lab03, mọi request đi qua cùng auth/error/config/security setup và URL không lộ cấu trúc file nội bộ.
- **Q13 — Regex route:** `/events/{id}/edit` được chuyển thành `#^/events/([^/]+)/edit$#`. `^`/`$` bắt toàn bộ path, tránh match một phần như `/events/1/edit/extra`.
- **Q14 — HTTP status:** 404 khi path/id không tồn tại; 405 khi path có nhưng method sai (kèm Allow); 403 khi đăng nhập nhưng thiếu quyền/ownership; redirect 303 về login khi cần xác thực.
- **Q15 — Autoload:** `spl_autoload_register()` nhận tên class và require file tương ứng khi class được dùng. Quy ước file/class trùng tên, thư mục tuân theo nhóm core/models/controllers/services để ánh xạ ổn định.

### 3.2 Code Reading & Code Fixing

- **C1 — Router regex:** `(.+)` có thể ăn `/` và regex không neo nên match dư. Đổi thành `([^/]+)`, thêm `^...$`; quote separator/pattern an toàn và giữ route tĩnh `/events/create` trước `/events/{id}`.
- **C2 — Public Event:** Property public cho phép capacity âm. Dùng private fields, constructor/setter validate, ví dụ `setCapacity()` gọi `capacityError()` và ném `InvalidArgumentException`; dữ liệu form dùng `fromInput()` để trả lỗi theo field.
- **C3 — Bảng sai:** Thay `self::$table` bằng `static::$table` để late static binding lấy `EventModel::$table`.
- **C4 — Controller vi phạm MVC/security:** Đang tạo PDO trong action, nội suy SQL id, echo HTML và tính pricing bằng if. Sửa thành parse ID/404 ở controller; `EventModel::find()` prepared query; `Tickets::availableFor()`/`TicketPricing`; render `events/show` bằng `$this->view()`.
- **C5 — Interface contract:** PHP báo implementation không tương thích chữ ký/return type với interface. Khai báo `isAvailable(Event $event): bool` và `price(Event $event): int`, `return intdiv($event->price()*80,100)`.
- **C6 — View form trống:** `View::render()` extract biến thành scope của include và đoạn controller truyền `'data'=>['title'=>...]`; nếu form vẫn trống thì kiểm tra `$data` có bị ghi đè/field key sai, action có render đúng view, và biến local `$data` được giữ trong view. `EXTR_SKIP` chỉ tránh overwrite biến local, không ngăn input `data` hợp lệ.

## 5. Test matrix và evidence

PHP 8.3.6/PHP 8.2.4, `pdo_mysql` và mbstring có. Lint (`php -l`) trên toàn bộ PHP trong hai app không báo lỗi; `tests/product_entity_check.php` PASS. MariaDB 10.11 đã chạy và hai schema đã import. HTTP checks: homepage, event list/detail/login 200; sport filter chỉ hai sport events; category injection không gây SQL error; invalid event 404; GET delete 405 với `Allow: POST`; student login rồi GET admin create/attendees 403; direct config/schema 404. Entity/ticket check: standard=100000, early=80000, group=90000, seats=28. Transaction test ghi early ticket 80.000đ; duplicate, early ở mốc 3 ngày, event full và event đã diễn ra đều bị từ chối; lượt test đã được hủy. Student không hủy được registration admin (403), hủy event đã qua bị chặn. Admin invalid form 422, fake image 422, capacity dưới số registrations 422, event có attendees không bị xóa. Hai PHP process tranh capacity=1: một accepted, một rejected, tổng một registration; event test được xóa.

| ID | Input / thao tác | Expected | Actual | Status | Evidence |
|---|---|---|---|---|---|
| T01 | GET `/events` mặc định | Chỉ event tương lai; HTTP 200 | Danh sách 200; sự kiện đã qua bị loại khỏi mặc định | PASS | `evidence/clubhub-events.png` |
| T02 | `category=sport&when=all` | Chỉ event sport, kể cả khi lọc all | Chỉ hai event sport | PASS | HTTP response/content check |
| T03 | category=`x' OR 1=1` | Bỏ qua input lạ, không SQL error | HTTP 200; danh sách bình thường | PASS | HTTP response check |
| T04 | `/events/abc`, `/events/999` | HTTP 404 | Cả hai trả 404 | PASS | HTTP response check |
| T05 | GET `/events/1/delete` | HTTP 405, `Allow: POST` | 405; Allow là POST | PASS | `evidence/clubhub-405.png` + header |
| T06 | Student GET `/events/create`, `/events/5/attendees` | HTTP 403 | Cả hai endpoint trả 403 | PASS | HTTP authenticated session check |
| T07 | Admin invalid event input | HTTP 422, field errors | 422; lỗi theo field | PASS | `evidence/clubhub-invalid-form-422.png` |
| T08 | Fake event image | Reject, no accepted upload | HTTP 422 image validation | PASS | `evidence/clubhub-fake-upload-422.png` |
| T09 | Register early ticket ≥7 days | Saved `price_paid` = 80% base | 80,000đ saved and displayed; test registration then canceled | PASS | `evidence/clubhub-my-events-earlybird.png` |
| T10 | Force early ticket at 3 days | Reject unavailable ticket | Registration rejected | PASS | HTTP registration check |
| T11 | Register same user/event twice | Second request rejected, one row | Duplicate rejected | PASS | HTTP registration check |
| T12 | Register full or past event | Reject with business rule | Full and past event rejected | PASS | HTTP registration check |
| T13 | Student cancels admin registration | HTTP 403 | HTTP 403 | PASS | HTTP authenticated session check |
| T14 | Reduce capacity below attendee count | HTTP 422; capacity error | HTTP 422; event unchanged | PASS | HTTP update check |
| T15 | Delete event with registrations | Reject; event retained | Delete blocked; event retained | PASS | HTTP delete check |
| T16 | Direct config/schema via `php -S` | No source content exposed | Both paths HTTP 404 | PASS (php -S only) | HTTP response check; XAMPP pending |
| T17 | Two simultaneous registrations, capacity=1 | At most one accepted | One accepted, one rejected, count=1 | PASS | Concurrent CLI probe, test event cleaned |

Concurrency probe: hai PHP process đăng ký đồng thời với capacity=1; một accepted, một bị từ chối, count=1. Event/row test đã được cleanup.

### MiniShop Instruction evidence/tests

| Check | Expected | Actual | Status | Evidence |
|---|---|---|---|---|
| Homepage | 200 | 200 | PASS | `evidence/minishop-home.png` |
| Product list/search | 200 and matching results | 200; list rendered; search flow exercised | PASS | `evidence/minishop-products.png` |
| `/products/999` | 404 | 404 | PASS | HTTP response check |
| GET `/products/1/delete` | 405 | 405 | PASS | `evidence/minishop-405.png` |
| Direct `/config/config.php` | No config content | 404 under `php -S` | PASS (php -S only) | HTTP response check |
| `product_entity_check.php` | Valid object + invalid setter/input guarded | Expected output incl. `setPrice(-5)` rejected | PASS | `evidence/minishop-product-entity.txt` |
| Student GET `/products/create` | 403 | 403 | PASS | `evidence/minishop-403-admin-route.png` |
| Admin create + valid JPG | Product created with image | Product #9, 450,000đ, stock 8 | PASS | `evidence/minishop-admin-create-success.png` |
| Admin update | New price/stock persisted | #9 changed to 425,000đ / stock 7 | PASS | `evidence/minishop-admin-update-success.png` |
| Invalid image upload | Reject with validation error | HTTP 422; JPG/PNG/WEBP error shown | PASS | `evidence/minishop-invalid-upload-422.png` |
| Checkout methods | COD and transfer fees differ | COD 15,000đ; transfer 0đ at subtotal 290,000đ | PASS | `evidence/minishop-checkout-fees.png` |
| COD order submission | Persist order, fee and total | Order #1: 290,000 + 15,000 = 305,000đ | PASS | `evidence/minishop-order-confirmation.png` |
| XAMPP deployment checks | Config inaccessible under Apache subdirectory | Not run; current runtime is `php -S` | NOT RUN | Requires XAMPP environment |

### Ảnh minh chứng giao diện

![ClubHub homepage](evidence/clubhub-home.png)

![ClubHub danh sách sự kiện](evidence/clubhub-events.png)

![ClubHub chi tiết sự kiện và các mức giá vé](evidence/clubhub-event-detail.png)

![ClubHub 405](evidence/clubhub-405.png)

![MiniShop homepage](evidence/minishop-home.png)

![MiniShop danh sách sản phẩm](evidence/minishop-products.png)

![MiniShop 405](evidence/minishop-405.png)

![ClubHub đăng nhập](evidence/clubhub-login.png)

![Admin xem danh sách người tham gia và doanh thu](evidence/clubhub-attendees.png)

![Lượt của tôi với vé sớm và giá snapshot](evidence/clubhub-my-events-earlybird.png)

![Form sự kiện trả lỗi 422 theo field](evidence/clubhub-invalid-form-422.png)

![Upload fake image bị từ chối](evidence/clubhub-fake-upload-422.png)

![MiniShop admin tạo sản phẩm có upload ảnh thành công](evidence/minishop-admin-create-success.png)

![MiniShop admin cập nhật giá và tồn kho](evidence/minishop-admin-update-success.png)

![MiniShop từ chối file upload không phải ảnh](evidence/minishop-invalid-upload-422.png)

![MiniShop checkout hiển thị phí COD và chuyển khoản](evidence/minishop-checkout-fees.png)

![MiniShop xác nhận đơn hàng COD](evidence/minishop-order-confirmation.png)

![Repository GitHub và commit history của nhánh PHPLab04](evidence/github-repository.png)

### Minh chứng bổ sung cần hoàn tất

1. Ảnh terminal cho router và Product entity: hiện có kết quả kiểm tra dạng văn bản tại `evidence/minishop-product-entity.txt`; chưa có ảnh terminal riêng.
2. Ảnh tạo sự kiện thành công trên ClubHub chưa được chụp. Các ảnh danh sách, chi tiết, lỗi validation và attendees đã có trong thư mục evidence.
3. Ảnh repository và commit history đã được chụp trong `evidence/github-repository.png`.

## 6. Chạy ứng dụng

Xem README trong `../minishop-mvc/` và `../clubhub/`. Tạo `config/config.php` từ `config/config.example.php` cục bộ, import `database/schema.sql`, chạy PHP built-in server với `-t public`. Không commit file cấu hình thật. `reference-docs/` được ignore theo yêu cầu.

## 7. Hạn chế và phần cần bổ sung

- Chưa kiểm tra riêng việc triển khai trong thư mục con bằng XAMPP/Apache; các kiểm tra HTTP hiện tại dùng PHP built-in server.
- Chưa có ảnh terminal cho Router và Product entity, cũng như ảnh tạo sự kiện thành công trong ClubHub.
- Kết quả kiểm tra sử dụng cơ sở dữ liệu local và dữ liệu mẫu của project; khi chạy trên máy khác cần import schema theo README.

## 8. GitHub & Kết luận

Repository: [nmquys/PHP-Lab, nhánh PHPLab04](https://github.com/nmquys/PHP-Lab/tree/PHPLab04). Nhánh hiển thị một commit và đang một commit ahead, hai commits behind `master` tại thời điểm chụp. Bài thực hiện hai ứng dụng MiniShop MVC và ClubHub, tập trung vào routing, MVC, entity validation, phân quyền, upload và xử lý giao dịch. Các kết quả đã kiểm tra được trình bày trong test matrix; những giới hạn còn lại được nêu tại Mục 7. Thư mục `reference-docs/` và file cấu hình runtime không được đưa vào Git.
