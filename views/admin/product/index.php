<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Quản lý sản phẩm</h4>
    <a href="index.php?page=product&action=create" class="btn btn-primary">+ Thêm sản phẩm</a>
</div>

<?php $mess = $_GET['mess'] ?? ''; ?>
<?php if ($mess === 'created'): ?><div class="alert alert-success">Thêm sản phẩm thành công.</div><?php endif; ?>
<?php if ($mess === 'updated'): ?><div class="alert alert-success">Cập nhật sản phẩm thành công.</div><?php endif; ?>
<?php if ($mess === 'deleted'): ?><div class="alert alert-success">Xóa sản phẩm thành công.</div><?php endif; ?>
<?php if ($mess === 'not_found'): ?><div class="alert alert-warning">Không tìm thấy sản phẩm.</div><?php endif; ?>
<?php if ($mess === 'fk_error'): ?><div class="alert alert-danger">Không thể xóa sản phẩm do ràng buộc dữ liệu.</div><?php endif; ?>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<form method="GET" action="index.php" class="card card-body mb-3">
    <input type="hidden" name="page" value="product">
    <div class="row g-2">
        <div class="col-md-4">
            <label class="form-label">Từ khóa</label>
            <input type="text" name="keyword" class="form-control" placeholder="Tên sản phẩm hoặc SKU..." value="<?= htmlspecialchars($keyword ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Danh mục</label>
            <select name="category_id" class="form-select">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat->id ?>" <?= (($categoryId ?? 0) == $cat->id) ? 'selected' : '' ?>><?= htmlspecialchars($cat->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Thương hiệu</label>
            <select name="brand_id" class="form-select">
                <option value="">Tất cả thương hiệu</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= $brand->id ?>" <?= (($brandId ?? 0) == $brand->id) ? 'selected' : '' ?>><?= htmlspecialchars($brand->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="">Tất cả</option>
                <option value="1" <?= (($status ?? '') === '1') ? 'selected' : '' ?>>Hoạt động</option>
                <option value="0" <?= (($status ?? '') === '0') ? 'selected' : '' ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Sắp xếp</label>
            <select name="sort" class="form-select">
                <?php $s = $sort ?? 'newest'; ?>
                <option value="newest" <?= $s === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                <option value="name_asc" <?= $s === 'name_asc' ? 'selected' : '' ?>>Tên A-Z</option>
                <option value="name_desc" <?= $s === 'name_desc' ? 'selected' : '' ?>>Tên Z-A</option>
                <option value="price_asc" <?= $s === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                <option value="price_desc" <?= $s === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                <option value="stock_desc" <?= $s === 'stock_desc' ? 'selected' : '' ?>>Tồn kho giảm dần</option>
            </select>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        <a href="index.php?page=product" class="btn btn-secondary">Làm mới</a>
    </div>
</form>

<p class="text-muted">Tìm thấy <?= (int)($totalRecords ?? count($products)) ?> sản phẩm.</p>

<?php if (empty($products) && empty($error)): ?>
    <div class="alert alert-info">Không tìm thấy sản phẩm phù hợp.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>STT</th><th>Ảnh</th><th>SKU</th><th>Tên sản phẩm</th><th>Danh mục</th>
                    <th>Thương hiệu</th><th>Giá bán</th><th>Tồn kho</th><th>Nổi bật</th><th>Trạng thái</th><th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $index => $product): ?>
                    <tr>
                        <td><?= ($offset ?? 0) + $index + 1 ?></td>
                        <td>
                            <?php if (!empty($product->image)): ?>
                                <img src="<?= BASE_URL ?>/uploads/products/<?= rawurlencode($product->image) ?>" width="70" class="img-thumbnail" alt="<?= htmlspecialchars($product->name) ?>">
                            <?php else: ?>
                                <img src="<?= BASE_URL ?>/assets/images/default-product.jpg" width="70" class="img-thumbnail" alt="Mặc định">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($product->sku ?? '') ?></td>
                        <td><?= htmlspecialchars($product->name) ?></td>
                        <td><?= htmlspecialchars($product->categoryName ?? '') ?></td>
                        <td><?= htmlspecialchars($product->brandName ?? '') ?></td>
                        <td>
                            <?php if ($product->salePrice !== null && $product->salePrice < $product->price): ?>
                                <div class="text-muted text-decoration-line-through"><?= number_format($product->price, 0, ',', '.') ?> đ</div>
                                <div class="text-danger fw-bold"><?= number_format($product->salePrice, 0, ',', '.') ?> đ</div>
                            <?php else: ?>
                                <?= number_format($product->price, 0, ',', '.') ?> đ
                            <?php endif; ?>
                        </td>
                        <td><?= (int)$product->quantity ?></td>
                        <td><?= $product->isFeatured ? '<span class="badge bg-info">Nổi bật</span>' : '' ?></td>
                        <td>
                            <?php if ((int)$product->status === 1): ?>
                                <span class="badge bg-success">Hoạt động</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Ngừng hoạt động</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-nowrap">
                            <a href="index.php?page=product&action=edit&id=<?= $product->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                            <form method="POST" action="index.php?page=product&action=delete" class="d-inline" onsubmit="return confirm('Xóa sản phẩm này?');">
                                <input type="hidden" name="id" value="<?= $product->id ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php if (($totalPages ?? 0) > 1): ?>
    <nav aria-label="Phân trang">
        <ul class="pagination justify-content-end">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php
                $params = [
                    'page' => 'product',
                    'keyword' => $keyword ?? '',
                    'category_id' => $categoryId ?? 0,
                    'brand_id' => $brandId ?? 0,
                    'status' => $status ?? '',
                    'sort' => $sort ?? 'newest',
                    'p' => $i,
                ];
                $url = 'index.php?' . http_build_query($params);
                ?>
                <li class="page-item <?= $i == ($currentPage ?? 1) ? 'active' : '' ?>">
                    <a class="page-link" href="<?= htmlspecialchars($url) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>