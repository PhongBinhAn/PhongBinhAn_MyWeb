<h2 class="mb-3">Tổng quan hệ thống</h2>
<?php if (!empty($error)): ?>
  <div class="alert alert-warning"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<div class="row g-3">
  <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="text-muted small">Danh mục</div><div class="fs-2 fw-bold"><?= $stats["categories"] ?? 0 ?></div></div></div>
  <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="text-muted small">Thương hiệu</div><div class="fs-2 fw-bold"><?= $stats["brands"] ?? 0 ?></div></div></div>
  <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="text-muted small">Sản phẩm giày</div><div class="fs-2 fw-bold"><?= $stats["products"] ?? 0 ?></div></div></div>
  <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="text-muted small">Người dùng</div><div class="fs-2 fw-bold"><?= $stats["users"] ?? 0 ?></div></div></div>
</div>
