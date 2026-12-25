<?php
require __DIR__ . '/lib/bootstrap.php';
$me = require_login($pdo);

$stmt = $pdo->prepare(
    'SELECT COUNT(*) AS total,
            SUM(status = \'open\') AS open_count,
            SUM(status = \'returned\') AS returned_count
     FROM items WHERE user_id = ?'
);
$stmt->execute([$me['id']]);
$stats = $stmt->fetch();

$stmt = $pdo->prepare(
    'SELECT id, title, category, location, found_date, status, photo
     FROM items WHERE user_id = ?
     ORDER BY found_date DESC, id DESC'
);
$stmt->execute([$me['id']]);
$items = $stmt->fetchAll();

$pageTitle = 'Tin của tôi';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head">
  <div>
    <h1>Tin của tôi</h1>
    <p class="muted">Chỉ các tin do @<?= e($me['username']) ?> đăng</p>
  </div>
  <a class="btn" href="item_create.php">+ Đăng tin</a>
</section>

<div class="stats">
  <div class="panel stat"><strong><?= (int)$stats['total'] ?></strong><span class="muted">Tổng tin</span></div>
  <div class="panel stat"><strong><?= (int)$stats['open_count'] ?></strong><span class="muted">Chưa trả</span></div>
  <div class="panel stat"><strong><?= (int)$stats['returned_count'] ?></strong><span class="muted">Đã trả lại</span></div>
</div>

<?php if (!$items): ?>
  <div class="panel empty">Bạn chưa đăng tin nào.</div>
<?php else: ?>
  <div class="panel table-wrap">
  <table class="table">
    <thead><tr><th>#</th><th>Tiêu đề</th><th>Danh mục</th><th>Nơi nhặt</th><th>Ngày</th><th>Trạng thái</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?= (int)$it['id'] ?></td>
        <td><a href="item.php?id=<?= (int)$it['id'] ?>"><?= e($it['title']) ?></a></td>
        <td><?= e(category_label($it['category'])) ?></td>
        <td><?= e($it['location']) ?></td>
        <td><?= e(format_date_vn($it['found_date'])) ?></td>
        <td><span class="badge badge-<?= e($it['status']) ?>"><?= e(status_label($it['status'])) ?></span></td>
        <td>
          <a class="btn sm ghost" href="item_edit.php?id=<?= (int)$it['id'] ?>">Sửa</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
