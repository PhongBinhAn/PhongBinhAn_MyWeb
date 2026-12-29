<?php $mess = $_GET["mess"] ?? ""; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Quản lý thương hiệu</h2>
  <a href="index.php?page=brand&action=create" class="btn btn-primary">+ Thêm thương hiệu</a>
</div>
<?php if ($mess === "deleted"): ?><div class="alert alert-success">Xóa thương hiệu thành công.</div>
<?php elseif ($mess === "created"): ?><div class="alert alert-success">Thêm thương hiệu thành công.</div>
<?php elseif ($mess === "updated"): ?><div class="alert alert-success">Cập nhật thương hiệu thành công.</div>
<?php elseif ($mess === "delete_failed"): ?><div class="alert alert-danger">Không thể xóa thương hiệu.</div>
<?php endif; ?>
<div class="card border-0 shadow-sm">
  <table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>ID</th><th>Tên thương hiệu</th><th>Slug</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
    <tbody>
      <?php foreach ($brands as $b): ?>
      <tr>
        <td><?= $b->id ?></td>
        <td class="fw-semibold"><?= htmlspecialchars($b->name) ?></td>
        <td><?= htmlspecialchars($b->slug ?? "") ?></td>
        <td><span class="badge <?= $b->status === 1 ? 'bg-success' : 'bg-secondary' ?>"><?= $b->status === 1 ? "Hoạt động" : "Ngừng" ?></span></td>
        <td class="text-end">
          <a href="index.php?page=brand&action=edit&id=<?= $b->id ?>" class="btn btn-warning btn-sm">Sửa</a>
          <form method="POST" action="index.php?page=brand&action=delete" class="d-inline" onsubmit="return confirm('Xóa thương hiệu này?')">
            <input type="hidden" name="id" value="<?= $b->id ?>">
            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
