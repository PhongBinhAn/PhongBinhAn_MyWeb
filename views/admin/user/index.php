<?php $mess = $_GET["mess"] ?? ""; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Quản lý người dùng</h2>
  <a href="index.php?page=user&action=create" class="btn btn-primary">+ Thêm người dùng</a>
</div>
<?php if ($mess === "deleted"): ?><div class="alert alert-success">Xóa người dùng thành công.</div>
<?php elseif ($mess === "created"): ?><div class="alert alert-success">Thêm người dùng thành công.</div>
<?php elseif ($mess === "updated"): ?><div class="alert alert-success">Cập nhật người dùng thành công.</div>
<?php elseif ($mess === "delete_failed"): ?><div class="alert alert-danger">Không thể xóa người dùng.</div>
<?php endif; ?>
<div class="card border-0 shadow-sm">
  <table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>ID</th><th>Họ tên</th><th>Username</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><?= $u->id ?></td>
        <td class="fw-semibold"><?= htmlspecialchars($u->fullname) ?></td>
        <td><?= htmlspecialchars($u->username) ?></td>
        <td><?= htmlspecialchars($u->email) ?></td>
        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($u->role) ?></span></td>
        <td><span class="badge <?= $u->status === 1 ? 'bg-success' : 'bg-secondary' ?>"><?= $u->status === 1 ? "Hoạt động" : "Bị khóa" ?></span></td>
        <td class="text-end">
          <a href="index.php?page=user&action=edit&id=<?= $u->id ?>" class="btn btn-warning btn-sm">Sửa</a>
          <form method="POST" action="index.php?page=user&action=delete" class="d-inline" onsubmit="return confirm('Xóa người dùng này?')">
            <input type="hidden" name="id" value="<?= $u->id ?>">
            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
