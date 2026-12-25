<?php
require __DIR__ . '/lib/bootstrap.php';
require_post();
verify_csrf();
[$me, $item] = require_item_manage($pdo);

$next = $item['status'] === 'open' ? 'returned' : 'open';
$stmt = $pdo->prepare('UPDATE items SET status = ? WHERE id = ?');
$stmt->execute([$next, $item['id']]);

flash('success', $next === 'returned'
    ? 'Đã đánh dấu tin #' . $item['id'] . ' là đã trả lại.'
    : 'Đã mở lại tin #' . $item['id'] . '.');
redirect_to('item.php?id=' . (int)$item['id']);
