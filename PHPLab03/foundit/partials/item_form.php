<?php
/** Cần: $data, $errors, $submitLabel. Tuỳ chọn: $currentPhoto, $requirePhoto */
$requirePhoto = $requirePhoto ?? false;
$currentPhoto = $currentPhoto ?? null;
?>
<form class="panel form" method="post" enctype="multipart/form-data" novalidate>
  <?= csrf_field() ?>
  <label>Tiêu đề
    <input name="title" value="<?= e($data['title']) ?>" maxlength="120">
  </label>
  <?php if (isset($errors['title'])): ?><p class="err"><?= e($errors['title']) ?></p><?php endif; ?>

  <label>Mô tả
    <textarea name="description" rows="5"><?= e($data['description']) ?></textarea>
  </label>
  <?php if (isset($errors['description'])): ?><p class="err"><?= e($errors['description']) ?></p><?php endif; ?>

  <div class="row2">
    <div>
      <label>Danh mục
        <select name="category">
          <option value="">— Chọn danh mục —</option>
          <?php foreach (CATEGORIES as $k => $label): ?>
            <option value="<?= e($k) ?>" <?= ($data['category'] ?? '') === $k ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php if (isset($errors['category'])): ?><p class="err"><?= e($errors['category']) ?></p><?php endif; ?>
    </div>
    <div>
      <label>Ngày nhặt
        <input type="date" name="found_date" value="<?= e($data['found_date']) ?>" max="<?= e(date('Y-m-d')) ?>">
      </label>
      <?php if (isset($errors['found_date'])): ?><p class="err"><?= e($errors['found_date']) ?></p><?php endif; ?>
    </div>
  </div>

  <label>Nơi nhặt
    <input name="location" value="<?= e($data['location']) ?>" maxlength="100" placeholder="Ví dụ: Thư viện tầng 1">
  </label>
  <?php if (isset($errors['location'])): ?><p class="err"><?= e($errors['location']) ?></p><?php endif; ?>

  <label>Ảnh<?= $requirePhoto ? ' (bắt buộc)' : ' (tuỳ chọn, để trống thì giữ ảnh cũ)' ?>
    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
  </label>
  <p class="muted small">JPG, PNG hoặc WEBP · tối đa 2 MB. Kiểu file được kiểm tra bằng nội dung (finfo), không tin đuôi file.</p>
  <?php if (isset($errors['photo'])): ?><p class="err"><?= e($errors['photo']) ?></p><?php endif; ?>

  <?php if ($currentPhoto): ?>
    <div class="current-image">
      <img src="<?= e(upload_url('items', $currentPhoto)) ?>" alt="Ảnh hiện tại">
      <span class="muted small">Ảnh hiện tại</span>
    </div>
  <?php endif; ?>

  <div class="actions">
    <button class="btn"><?= e($submitLabel) ?></button>
    <a class="btn ghost" href="<?= isset($item) ? 'item.php?id=' . (int)$item['id'] : 'index.php' ?>">Huỷ</a>
  </div>
</form>
