<?php
require __DIR__ . '/lib/bootstrap.php';
$me = require_login($pdo);

$data   = ['title' => '', 'description' => '', 'location' => '', 'category' => '', 'found_date' => date('Y-m-d')];
$errors = [];

if (is_post()) {
    verify_csrf();
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $data   = $result['data'];

    $photo = null;
    if (!$errors) {
        $up = save_uploaded_image($_FILES['photo'] ?? null, 'items', $config['upload_max_bytes']);
        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        } elseif ($up['name'] === null) {
            $errors['photo'] = 'Ảnh là bắt buộc khi đăng tin.';
        } else {
            $photo = $up['name'];
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO items (user_id, title, description, category, location, found_date, photo)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $me['id'],
                $data['title'],
                $data['description'],
                $data['category'],
                $data['location'],
                $data['found_date'],
                $photo,
            ]);
            $newId = (int)$pdo->lastInsertId();
            flash('success', 'Đã đăng tin #' . $newId . '.');
            redirect_to('item.php?id=' . $newId);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            delete_upload('items', $photo);
            $errors['form'] = 'Không lưu được tin. Vui lòng thử lại.';
        }
    }
}

$pageTitle = 'Đăng tin';
$submitLabel = 'Đăng tin';
$requirePhoto = true;
require __DIR__ . '/partials/header.php';
?>
<section class="page-head"><h1>Đăng tin nhặt được</h1></section>
<?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= e($errors['form']) ?></div><?php endif; ?>
<?php require __DIR__ . '/partials/item_form.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
