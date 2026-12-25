<?php
declare(strict_types=1);

const CATEGORIES = [
    'electronics' => 'Đồ điện tử',
    'documents'   => 'Giấy tờ / thẻ',
    'wallet'      => 'Ví / tiền',
    'clothing'    => 'Quần áo / balo',
    'other'       => 'Khác',
];

const STATUSES = [
    'open'     => 'Chưa trả',
    'returned' => 'Đã trả lại',
];

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect_to(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403);
        exit('403 — CSRF token không hợp lệ. Hãy tải lại trang và thử lại.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function category_label(string $key): string
{
    return CATEGORIES[$key] ?? $key;
}

function status_label(string $key): string
{
    return STATUSES[$key] ?? $key;
}

function format_date_vn(string $ymd): string
{
    $dt = DateTime::createFromFormat('Y-m-d', $ymd);
    return $dt ? $dt->format('d/m/Y') : $ymd;
}

function abort_page(int $code, string $title, string $message): never
{
    http_response_code($code);
    $pageTitle = $title;
    require __DIR__ . '/../partials/header.php';
    echo '<section class="panel center"><h1>' . e((string)$code) . ' — ' . e($title) . '</h1>'
       . '<p>' . e($message) . '</p>'
       . '<p><a class="btn" href="index.php">Về danh sách tin</a></p></section>';
    require __DIR__ . '/../partials/footer.php';
    exit;
}

function require_post(): void
{
    if (!is_post()) {
        http_response_code(405);
        header('Allow: POST');
        exit('405 — Method Not Allowed');
    }
}

/**
 * @return array{errors: array<string,string>, data: array<string,mixed>}
 */
function validate_item(array $input): array
{
    $errors = [];
    $title       = trim((string)($input['title'] ?? ''));
    $description = trim((string)($input['description'] ?? ''));
    $location    = trim((string)($input['location'] ?? ''));
    $category    = (string)($input['category'] ?? '');
    $foundDate   = (string)($input['found_date'] ?? '');

    if (mb_strlen($title) < 3 || mb_strlen($title) > 120) {
        $errors['title'] = 'Tiêu đề phải từ 3 đến 120 ký tự.';
    }
    if (mb_strlen($description) < 10 || mb_strlen($description) > 1000) {
        $errors['description'] = 'Mô tả phải từ 10 đến 1000 ký tự.';
    }
    if (mb_strlen($location) < 2 || mb_strlen($location) > 100) {
        $errors['location'] = 'Nơi nhặt phải từ 2 đến 100 ký tự.';
    }
    if (!isset(CATEGORIES[$category])) {
        $errors['category'] = 'Chọn một danh mục hợp lệ.';
    }

    $dt = DateTime::createFromFormat('Y-m-d', $foundDate);
    $validDate = $dt instanceof DateTime && $dt->format('Y-m-d') === $foundDate;
    if (!$validDate) {
        $errors['found_date'] = 'Ngày nhặt phải đúng định dạng YYYY-MM-DD.';
    } else {
        $today = new DateTime('today');
        if ($dt > $today) {
            $errors['found_date'] = 'Ngày nhặt không được ở tương lai.';
        }
    }

    return [
        'errors' => $errors,
        'data'   => [
            'title'       => $title,
            'description' => $description,
            'location'    => $location,
            'category'    => $category,
            'found_date'  => $foundDate,
        ],
    ];
}
