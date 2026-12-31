<h4>Thêm sản phẩm</h4>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<form method="POST" action="index.php?page=product&action=store" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Tên sản phẩm *</label>
        <input type="text" name="name" class="form-control" maxlength="200" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Mã SKU</label>
            <input type="text" name="sku" class="form-control" maxlength="50" value="<?= htmlspecialchars($old['sku'] ?? '') ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" maxlength="250" value="<?= htmlspecialchars($old['slug'] ?? '') ?>">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Danh mục *</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat->id ?>" <?= (($old['category_id'] ?? '') == $cat->id) ? 'selected' : '' ?>><?= htmlspecialchars($cat->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Thương hiệu</label>
            <select name="brand_id" class="form-select">
                <option value="">-- Chọn thương hiệu --</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= $brand->id ?>" <?= (($old['brand_id'] ?? '') == $brand->id) ? 'selected' : '' ?>><?= htmlspecialchars($brand->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá bán *</label>
            <input type="number" name="price" class="form-control" min="0" step="1" value="<?= htmlspecialchars((string)($old['price'] ?? '0')) ?>" required>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá khuyến mãi</label>
            <input type="number" name="sale_price" class="form-control" min="0" step="1" value="<?= htmlspecialchars((string)($old['sale_price'] ?? '')) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Số lượng tồn kho</label>
            <input type="number" name="quantity" class="form-control" min="0" step="1" value="<?= htmlspecialchars((string)($old['quantity'] ?? '0')) ?>">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Hình ảnh sản phẩm</label>
        <div class="mb-2">
            <img id="preview" src="<?= BASE_URL ?>/assets/images/default-product.jpg" width="200" class="img-thumbnail" alt="Xem trước hình ảnh">
        </div>
        <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/webp">
        <small class="text-muted">Định dạng JPG, PNG, WEBP. Tối đa 200KB.</small>
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= (($old['status'] ?? 1) == 1) ? 'selected' : '' ?>>Hoạt động</option>
                <option value="0" <?= (($old['status'] ?? 1) == 0) ? 'selected' : '' ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <div class="col-md-6 mb-3 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" class="form-check-input" <?= !empty($old['is_featured']) ? 'checked' : '' ?>>
                <label for="is_featured" class="form-check-label">Sản phẩm nổi bật</label>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=product" class="btn btn-secondary">Quay lại</a>
</form>
<script src="<?= BASE_URL ?>/assets/js/image-preview.js"></script>