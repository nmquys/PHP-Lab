<?php
require __DIR__ . '/lib/bootstrap.php';
$me = current_user($pdo);

$q        = trim((string)($_GET['q'] ?? ''));
$page     = max(1, (int)($_GET['page'] ?? 1));
$category = (string)($_GET['category'] ?? '');
$status   = (string)($_GET['status'] ?? 'open');

if (!isset(CATEGORIES[$category])) {
    $category = '';
}
if ($status !== 'all' && !isset(STATUSES[$status])) {
    $status = 'open';
}

$where  = [];
$params = [];
if ($status !== 'all') {
    $where[] = 'i.status = :status';
    $params[':status'] = $status;
}
if ($category !== '') {
    $where[] = 'i.category = :category';
    $params[':category'] = $category;
}
if ($q !== '') {
    $where[] = '(i.title LIKE :q_title OR i.location LIKE :q_loc)';
    $like = '%' . $q . '%';
    $params[':q_title'] = $like;
    $params[':q_loc']   = $like;
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$stmt = $pdo->prepare("SELECT COUNT(*) FROM items i $whereSql");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();

$perPage = $config['per_page'];
$pages   = max(1, (int)ceil($total / $perPage));
$page    = min($page, $pages);
$offset  = ($page - 1) * $perPage;

$sql = "SELECT i.id, i.title, i.category, i.location, i.found_date, i.status, i.photo,
               u.username AS owner
        FROM items i JOIN users u ON u.id = i.user_id
        $whereSql
        ORDER BY i.found_date DESC, i.id DESC
        LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

$filterQs = ['q' => $q, 'category' => $category, 'status' => $status];

$pageTitle = 'Tin nhặt được';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head">
  <div>
    <h1>Tin nhặt được</h1>
    <p class="muted"><?= $total ?> tin<?= $q !== '' ? ' khớp với “' . e($q) . '”' : '' ?></p>
  </div>
  <?php if ($me): ?>
    <a class="btn" href="item_create.php">+ Đăng tin</a>
  <?php endif; ?>
</section>

<form class="panel toolbar" method="get" action="index.php">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tiêu đề hoặc nơi nhặt...">
  <select name="category">
    <option value="">Mọi danh mục</option>
    <?php foreach (CATEGORIES as $k => $label): ?>
      <option value="<?= e($k) ?>" <?= $category === $k ? 'selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="status">
    <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Chưa trả</option>
    <option value="returned" <?= $status === 'returned' ? 'selected' : '' ?>>Đã trả lại</option>
    <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Mọi trạng thái</option>
  </select>
  <button class="btn">Lọc</button>
  <?php if ($q !== '' || $category !== '' || $status !== 'open'): ?>
    <a class="btn ghost" href="index.php">Xoá lọc</a>
  <?php endif; ?>
</form>

<?php if (!$items): ?>
  <div class="panel empty">Không tìm thấy tin nào.</div>
<?php else: ?>
  <section class="grid">
    <?php foreach ($items as $it): ?>
      <a class="card" href="item.php?id=<?= (int)$it['id'] ?>">
        <div class="thumb">
          <?php
            $src = upload_url('items', $it['photo']);
            $path = __DIR__ . '/uploads/items/' . basename((string)$it['photo']);
          ?>
          <?php if ($it['photo'] && is_file($path)): ?>
            <img src="<?= e($src) ?>" alt="<?= e($it['title']) ?>">
          <?php else: ?>
            <span class="noimg">Chưa có ảnh</span>
          <?php endif; ?>
        </div>
        <div class="card-body">
          <p>
            <span class="badge badge-<?= e($it['status']) ?>"><?= e(status_label($it['status'])) ?></span>
            <span class="badge badge-cat"><?= e(category_label($it['category'])) ?></span>
          </p>
          <h3><?= e($it['title']) ?></h3>
          <p class="meta"><?= e($it['location']) ?> · <?= e(format_date_vn($it['found_date'])) ?></p>
          <p class="meta">Đăng bởi @<?= e($it['owner']) ?></p>
        </div>
      </a>
    <?php endforeach; ?>
  </section>

  <?php if ($pages > 1): ?>
    <nav class="pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php $url = 'index.php?' . http_build_query($filterQs + ['page' => $i]); ?>
        <a class="<?= $i === $page ? 'current' : '' ?>" href="<?= e($url) ?>"><?= $i ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
