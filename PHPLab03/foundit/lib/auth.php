<?php
declare(strict_types=1);

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role']    = $user['role'];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function current_user(PDO $pdo): ?array
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }
    if (empty($_SESSION['user_id'])) {
        return $cache = null;
    }
    $stmt = $pdo->prepare('SELECT id, username, email, full_name, role, avatar FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user) {
        logout_user();
        return $cache = null;
    }
    $_SESSION['role'] = $user['role'];
    return $cache = $user;
}

function require_login(PDO $pdo): array
{
    $user = current_user($pdo);
    if ($user === null) {
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect_to('login.php');
    }
    return $user;
}

function require_role(PDO $pdo, string $role): array
{
    $user = require_login($pdo);
    if ($user['role'] !== $role) {
        abort_page(403, 'Forbidden', 'Bạn đã đăng nhập nhưng không có quyền truy cập trang này.');
    }
    return $user;
}

function is_admin(?array $user): bool
{
    return $user !== null && $user['role'] === 'admin';
}

function can_manage_item(?array $user, array $item): bool
{
    if ($user === null) {
        return false;
    }
    if ($user['role'] === 'admin') {
        return true;
    }
    return (int)$user['id'] === (int)$item['user_id'];
}

/**
 * Tìm tin theo id. Không tồn tại / id không hợp lệ → 404.
 * Đã đăng nhập nhưng không phải chủ và không phải admin → 403.
 *
 * @return array{0: array, 1: array} [$user, $item]
 */
function require_item_manage(PDO $pdo): array
{
    $user = require_login($pdo);
    $id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        abort_page(404, 'Không tìm thấy', 'Tin không tồn tại.');
    }
    $stmt = $pdo->prepare('SELECT * FROM items WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        abort_page(404, 'Không tìm thấy', 'Tin không tồn tại.');
    }
    if (!can_manage_item($user, $item)) {
        abort_page(403, 'Forbidden', 'Bạn không có quyền quản lý tin này.');
    }
    return [$user, $item];
}
