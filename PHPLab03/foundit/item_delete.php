<?php
require __DIR__ . '/lib/bootstrap.php';
require_post();
verify_csrf();
[$me, $item] = require_item_manage($pdo);

$stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
$stmt->execute([$item['id']]);

if ($stmt->rowCount() === 1) {
    delete_upload('items', $item['photo']);
    flash('success', 'Đã xoá tin #' . $item['id'] . '.');
} else {
    flash('error', 'Không xoá được tin.');
}
redirect_to('index.php');
