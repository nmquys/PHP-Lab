<?php
require __DIR__ . '/lib/bootstrap.php';
$me = current_user($pdo);

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$item = false;
if ($id !== false) {
    $stmt = $pdo->prepare(
        'SELECT i.*, u.username, u.full_name, u.email
         FROM items i JOIN users u ON u.id = i.user_id
         WHERE i.id = ?'
    );
    $stmt->execute([$id]);
    $item = $stmt->fetch();
}
if (!$item) {
    abort_page(404, 'Không tìm thấy', 'Tin không tồn tại.');
}

$canManage = can_manage_item($me, $item);
$pageTitle = $item['title'];
require __DIR__ . '/partials/header.php';

$photoPath = __DIR__ . '/uploads/items/' . basename((string)$item['photo']);
?>
<article class="detail">
  <div class="detail-photo panel" style="padding:0;overflow:hidden">
    <?php if ($item['photo'] && is_file($photoPath)): ?>
      <img src="<?= e(upload_url('items', $item['photo'])) ?>" alt="<?= e($item['title']) ?>">
    <?php else: ?>
      <div class="thumb" style="height:280px"><span class="noimg">Chưa có ảnh trên máy (hãy upload khi sửa tin)</span></div>
    <?php endif; ?>
  </div>
  <div class="detail-body panel">
    <p>
      <span class="badge badge-<?= e($item['status']) ?>"><?= e(status_label($item['status'])) ?></span>
      <span class="badge badge-cat"><?= e(category_label($item['category'])) ?></span>
    </p>
    <h1><?= e($item['title']) ?></h1>
    <dl class="kv">
      <dt>Nơi nhặt</dt><dd><?= e($item['location']) ?></dd>
      <dt>Ngày nhặt</dt><dd><?= e(format_date_vn($item['found_date'])) ?></dd>
      <dt>Người đăng</dt><dd><?= e($item['full_name']) ?> (@<?= e($item['username']) ?>)</dd>
      <?php if ($me): ?>
        <dt>Email liên hệ</dt><dd><?= e($item['email']) ?></dd>
      <?php else: ?>
        <dt>Email liên hệ</dt>
        <dd class="muted">Đăng nhập để xem email người đăng. <a href="login.php">Đăng nhập</a></dd>
      <?php endif; ?>
    </dl>
    <p><?= nl2br(e($item['description'])) ?></p>

    <?php if ($canManage): ?>
      <div class="actions" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:16px">
        <a class="btn sm ghost" href="item_edit.php?id=<?= (int)$item['id'] ?>">Sửa</a>
        <form method="post" action="item_status.php" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
          <button class="btn sm">
            <?= $item['status'] === 'open' ? 'Đánh dấu đã trả' : 'Mở lại tin' ?>
          </button>
        </form>
        <form method="post" action="item_delete.php" class="inline"
              onsubmit="return confirm('Xoá tin này? Ảnh đính kèm cũng sẽ bị xoá.');">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
          <button class="btn sm danger">Xoá</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</article>
<?php require __DIR__ . '/partials/footer.php'; ?>
