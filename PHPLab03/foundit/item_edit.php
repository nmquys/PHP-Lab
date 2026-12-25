<?php
require __DIR__ . '/lib/bootstrap.php';
[$me, $item] = require_item_manage($pdo);

$data   = [
    'title'       => $item['title'],
    'description' => $item['description'],
    'location'    => $item['location'],
    'category'    => $item['category'],
    'found_date'  => $item['found_date'],
];
$errors = [];

if (is_post()) {
    verify_csrf();
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $data   = $result['data'];

    $photo = $item['photo'];
    $newPhoto = null;
    if (!$errors) {
        $up = save_uploaded_image($_FILES['photo'] ?? null, 'items', $config['upload_max_bytes']);
        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        } elseif ($up['name'] !== null) {
            $newPhoto = $up['name'];
            $photo = $newPhoto;
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE items SET title = ?, description = ?, category = ?, location = ?, found_date = ?, photo = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['title'],
            $data['description'],
            $data['category'],
            $data['location'],
            $data['found_date'],
            $photo,
            $item['id'],
        ]);
        if ($newPhoto !== null && $newPhoto !== $item['photo']) {
            delete_upload('items', $item['photo']);
        }
        flash('success', 'Đã cập nhật tin #' . $item['id'] . '.');
        redirect_to('item.php?id=' . (int)$item['id']);
    }
}

$pageTitle = 'Sửa tin';
$submitLabel = 'Cập nhật';
$requirePhoto = false;
$currentPhoto = $item['photo'];
require __DIR__ . '/partials/header.php';
?>
<section class="page-head"><h1>Sửa tin #<?= (int)$item['id'] ?></h1></section>
<?php require __DIR__ . '/partials/item_form.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
