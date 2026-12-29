<?php
require_once __DIR__ . "/dao/CategoryDAO.php";
require_once __DIR__ . "/dao/ProductDAO.php";

$selectedCat = isset($_GET["category"]) ? (int) $_GET["category"] : 0;
$keyword     = trim($_GET["q"] ?? "");
$categories  = [];
$products    = [];
$dbError     = "";

try {
    $categories = (new CategoryDAO())->getAll();
    $productDao = new ProductDAO();

    $ref = new ReflectionMethod($productDao, "getAll");
    if ($ref->getNumberOfParameters() >= 2) {
        $products = $productDao->getAll(
            $selectedCat > 0 ? $selectedCat : null,
            $keyword !== "" ? $keyword : null
        );
    } else {
        $products = $productDao->getAll();
        if ($selectedCat > 0) {
            $products = array_values(array_filter(
                $products,
                fn($p) => (int) ($p->categoryId ?? $p->category_id ?? 0) === $selectedCat
            ));
        }
        if ($keyword !== "") {
            $kw = mb_strtolower($keyword, "UTF-8");
            $products = array_values(array_filter($products, function ($p) use ($kw) {
                $name = mb_strtolower((string) ($p->name ?? ""), "UTF-8");
                $sku  = mb_strtolower((string) ($p->sku ?? ""), "UTF-8");
                return str_contains($name, $kw) || str_contains($sku, $kw);
            }));
        }
    }
} catch (Throwable $e) {
    $dbError = "Lỗi tải dữ liệu: " . $e->getMessage();
}

$qParam = $keyword !== "" ? "&q=" . urlencode($keyword) : "";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PhongBinhAn_MyWeb - Cửa hàng giày</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    :root {
      --bg-page: #f5f6f8;
      --ink-main: #111827;
      --accent: #f59e0b;
    }
    body {
      background: var(--bg-page);
      color: var(--ink-main);
    }
    .hero-box {
      background: radial-gradient(circle at top right, #374151, #111827 65%);
      color: #fff;
      border-radius: 18px;
    }
    .shoe-card {
      border: 0;
      border-radius: 14px;
      overflow: hidden;
      transition: transform .18s ease, box-shadow .18s ease;
    }
    .shoe-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 28px rgba(17, 24, 39, .1);
    }
    .shoe-thumb-wrap {
      position: relative;
      background: #fff;
      height: 210px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-bottom: 1px solid #eef0f3;
    }
    .shoe-thumb {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .sale-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      font-size: .75rem;
    }
    .filter-pill.active {
      background: var(--ink-main);
      color: #fff;
      border-color: var(--ink-main);
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold tracking-tight" href="index.php">An_ShoeShop</a>
      <div class="d-flex align-items-center gap-2">
        <a href="#catalog" class="btn btn-outline-light btn-sm d-none d-sm-inline-block">Danh mục giày</a>
        <a href="admin/index.php" class="btn btn-warning btn-sm fw-semibold">Quản trị Admin</a>
      </div>
    </div>
  </nav>

  <main class="container py-4 py-md-5">
    <section class="hero-box p-4 p-md-5 mb-4 shadow-sm">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <span class="badge text-bg-warning mb-2">Bộ sưu tập 2026</span>
          <h1 class="display-6 fw-bold mb-2">Sneaker, chạy bộ &amp; giày da cho mọi bước chân</h1>
          <p class="text-white-50 mb-3">
            Khám phá <?= count($products) ?> mẫu đang hiển thị từ CSDL <code>myshop</code>, lọc nhanh theo danh mục hoặc mã SKU.
          </p>
          <a href="#catalog" class="btn btn-warning fw-semibold px-4">Xem sản phẩm</a>
        </div>
        <div class="col-lg-4 text-center">
          <img src="assets/images/shoe-1.svg"
               onerror="this.onerror=null;this.src='https://placehold.co/320x200/1f2937/f59e0b?text=ShoeShop';"
               alt="Shoe showcase"
               class="img-fluid rounded-3 bg-white p-2"
               style="max-height: 190px; object-fit: contain;">
        </div>
      </div>
    </section>

    <?php if ($dbError !== ""): ?>
      <div class="alert alert-danger shadow-sm"><?= htmlspecialchars($dbError) ?></div>
    <?php endif; ?>

    <section id="catalog">
      <form method="GET" action="index.php" class="card border-0 shadow-sm p-3 mb-3 rounded-4">
        <div class="row g-2 align-items-center">
          <?php if ($selectedCat > 0): ?>
            <input type="hidden" name="category" value="<?= $selectedCat ?>">
          <?php endif; ?>
          <div class="col-md-9">
            <input type="text" name="q" class="form-control"
                   value="<?= htmlspecialchars($keyword) ?>"
                   placeholder="Tìm theo tên giày, mã SKU...">
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-dark w-100">Tìm kiếm</button>
            <?php if ($keyword !== "" || $selectedCat > 0): ?>
              <a href="index.php" class="btn btn-outline-secondary">Xóa lọc</a>
            <?php endif; ?>
          </div>
        </div>
      </form>

      <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="index.php<?= $keyword !== "" ? "?q=" . urlencode($keyword) : "" ?>"
           class="btn btn-sm rounded-pill px-3 <?= $selectedCat === 0 ? "btn-dark" : "btn-outline-dark" ?>">
          Tất cả
        </a>
        <?php foreach ($categories as $c): ?>
          <?php $cid = (int) ($c->id ?? 0); ?>
          <a href="index.php?category=<?= $cid ?><?= $qParam ?>"
             class="btn btn-sm rounded-pill px-3 <?= $selectedCat === $cid ? "btn-dark" : "btn-outline-dark" ?>">
            <?= htmlspecialchars((string) ($c->name ?? "")) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if (empty($products) && $dbError === ""): ?>
        <div class="alert alert-info rounded-4">
          Không tìm thấy sản phẩm phù hợp<?= $keyword !== "" ? ' với từ khóa "' . htmlspecialchars($keyword) . '"' : "" ?>.
        </div>
      <?php endif; ?>

      <div class="row g-4">
        <?php foreach ($products as $p): ?>
          <?php
            $img       = trim((string) ($p->image ?? ""));
            $imgSrc    = $img !== "" ? "assets/images/" . $img : "assets/images/shoe-1.svg";
            $name      = (string) ($p->name ?? "");
            $sku       = (string) ($p->sku ?? "");
            $price     = (float) ($p->price ?? 0);
            $salePrice = $p->salePrice ?? $p->sale_price ?? null;
            $hasSale   = $salePrice !== null && $salePrice !== "" && (float) $salePrice > 0 && (float) $salePrice < $price;
            $catName   = (string) ($p->categoryName ?? $p->category_name ?? "");
            $brandName = (string) ($p->brandName ?? $p->brand_name ?? "");
            $qty       = (int) ($p->quantity ?? 0);
          ?>
          <div class="col-sm-6 col-lg-3">
            <div class="card shoe-card shadow-sm h-100">
              <div class="shoe-thumb-wrap">
                <?php if ($hasSale): ?>
                  <span class="badge text-bg-danger sale-badge">Giảm giá</span>
                <?php endif; ?>
                <img src="<?= htmlspecialchars($imgSrc) ?>"
                     onerror="this.onerror=null;this.src='assets/images/shoe-1.svg';"
                     alt="<?= htmlspecialchars($name) ?>"
                     class="shoe-thumb">
              </div>
              <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center small text-muted mb-1">
                  <span class="text-truncate">
                    <?= htmlspecialchars($brandName) ?><?= ($brandName && $catName) ? " · " : "" ?><?= htmlspecialchars($catName) ?>
                  </span>
                  <span class="ms-2 text-nowrap">Kho: <?= $qty ?></span>
                </div>
                <h2 class="h6 fw-bold mb-1"><?= htmlspecialchars($name) ?></h2>
                <div class="small text-secondary mb-3">SKU: <?= htmlspecialchars($sku) ?></div>
                <div class="mt-auto">
                  <?php if ($hasSale): ?>
                    <span class="text-danger fw-bold fs-6"><?= number_format((float) $salePrice, 0, ",", ".") ?>đ</span>
                    <small class="text-muted text-decoration-line-through ms-1"><?= number_format($price, 0, ",", ".") ?>đ</small>
                  <?php else: ?>
                    <span class="fw-bold fs-6"><?= number_format($price, 0, ",", ".") ?>đ</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <footer class="bg-white border-top py-3 mt-5 text-center text-muted small">
    <div class="container">
      &copy; 2026 PhongBinhAn_MyWeb &middot; PHP 8 + PDO + MySQL + Bootstrap 5
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>