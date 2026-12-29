<h2 class="mb-3">Danh sách sản phẩm giày</h2>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card border-0 shadow-sm">
  <table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>Ảnh</th><th>Tên giày</th><th>Danh mục</th><th>Thương hiệu</th><th>Giá</th><th>Kho</th></tr></thead>
    <tbody>
      <?php foreach ($products as $p): ?>
      <tr>
        <td><img src="../assets/images/<?= htmlspecialchars($p->image ?: 'shoe-1.svg') ?>" alt="<?= htmlspecialchars($p->name) ?>" width="84" class="rounded"></td>
        <td class="fw-semibold"><?= htmlspecialchars($p->name) ?><div class="small text-muted"><?= htmlspecialchars($p->sku ?? '') ?></div></td>
        <td><?= htmlspecialchars($p->categoryName ?? '') ?></td>
        <td><?= htmlspecialchars($p->brandName ?? '') ?></td>
        <td>
          <?php if ($p->salePrice !== null): ?>
            <span class="text-danger fw-bold"><?= number_format($p->salePrice, 0, ',', '.') ?>đ</span>
            <small class="text-muted text-decoration-line-through d-block"><?= number_format($p->price, 0, ',', '.') ?>đ</small>
          <?php else: ?>
            <span class="fw-bold"><?= number_format($p->price, 0, ',', '.') ?>đ</span>
          <?php endif; ?>
        </td>
        <td><?= $p->quantity ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
