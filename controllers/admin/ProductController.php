<?php
require_once PROJECT_ROOT . '/dao/ProductDAO.php';
require_once PROJECT_ROOT . '/dao/CategoryDAO.php';
require_once PROJECT_ROOT . '/dao/BrandDAO.php';
require_once PROJECT_ROOT . '/helpers/upload.php';

class ProductController
{
    public function index(): void
    {
        $title = 'Quản lý sản phẩm';
        $error = '';
        $products = [];
        $categories = [];
        $brands = [];
        $totalRecords = 0;
        $totalPages = 0;
        $offset = 0;

        $keyword    = trim($_GET['keyword'] ?? '');
        $categoryId = (int)($_GET['category_id'] ?? 0);
        $brandId    = (int)($_GET['brand_id'] ?? 0);
        $status     = $_GET['status'] ?? '';
        $sort       = $_GET['sort'] ?? 'newest';

        $currentPage = max(1, (int)($_GET['p'] ?? 1));
        $pageSize = 10;

        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();

            $productDAO = new ProductDAO();
            $totalRecords = $productDAO->countProducts($keyword, $categoryId, $brandId, $status);
            $totalPages = (int)ceil($totalRecords / $pageSize);
            $currentPage = min($currentPage, max(1, $totalPages));
            $offset = ($currentPage - 1) * $pageSize;

            $products = $productDAO->search($keyword, $categoryId, $brandId, $status, $sort, $pageSize, $offset);
        } catch (PDOException $e) {
            $error = 'Không thể tải danh sách sản phẩm.';
        }

        ob_start();
        require PROJECT_ROOT . '/views/admin/product/index.php';
        $content = ob_get_clean();
        require PROJECT_ROOT . '/views/admin/layouts/main.php';
    }

    public function create(): void
    {
        $title = 'Thêm sản phẩm';
        $error = '';
        $categories = [];
        $brands = [];
        $old = [
            'name' => '', 'sku' => '', 'slug' => '', 'category_id' => '',
            'brand_id' => '', 'price' => '0', 'sale_price' => '',
            'quantity' => '0', 'description' => '', 'is_featured' => 0, 'status' => 1,
        ];

        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error = 'Không thể tải dữ liệu.';
        }

        ob_start();
        require PROJECT_ROOT . '/views/admin/product/create.php';
        $content = ob_get_clean();
        require PROJECT_ROOT . '/views/admin/layouts/main.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $title = 'Thêm sản phẩm';
        $error = '';
        $productDAO = new ProductDAO();

        $old = [
            'name'        => trim($_POST['name'] ?? ''),
            'sku'         => trim($_POST['sku'] ?? ''),
            'slug'        => trim($_POST['slug'] ?? ''),
            'category_id' => $_POST['category_id'] ?? '',
            'brand_id'    => $_POST['brand_id'] ?? '',
            'price'       => $_POST['price'] ?? '0',
            'sale_price'  => $_POST['sale_price'] ?? '',
            'quantity'    => $_POST['quantity'] ?? '0',
            'description' => trim($_POST['description'] ?? ''),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'status'      => $_POST['status'] ?? '1',
        ];

        $error = $this->validateProductData($old, $productDAO, null);

        $uploadedFileName = null;
        $folder = PROJECT_ROOT . '/uploads/products';

        if ($error === '') {
            try {
                $uploadedFileName = uploadImage($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE], $folder);

                $product = new Product($old['name']);
                $product->sku = $old['sku'] !== '' ? $old['sku'] : null;
                $product->slug = $old['slug'] !== '' ? $old['slug'] : $this->makeSlug($old['name']);
                $product->categoryId = (int)$old['category_id'];
                $product->brandId = $old['brand_id'] !== '' ? (int)$old['brand_id'] : null;
                $product->price = (float)$old['price'];
                $product->salePrice = $old['sale_price'] !== '' ? (float)$old['sale_price'] : null;
                $product->quantity = (int)$old['quantity'];
                $product->description = $old['description'] !== '' ? $old['description'] : null;
                $product->isFeatured = $old['is_featured'];
                $product->status = (int)$old['status'];
                $product->image = $uploadedFileName;

                if ($productDAO->insert($product)) {
                    header('Location: ' . BASE_URL . '/admin/index.php?page=product&mess=created');
                    exit;
                }
                $error = 'Thêm sản phẩm không thành công.';
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            } catch (PDOException $e) {
                $error = 'Không thể lưu sản phẩm vào CSDL.';
            }

            if ($error !== '' && $uploadedFileName !== null) {
                deleteImage($uploadedFileName, $folder);
            }
        }

        $categories = $brands = [];
        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error .= ' Không thể tải dữ liệu danh mục, thương hiệu.';
        }

        ob_start();
        require PROJECT_ROOT . '/views/admin/product/create.php';
        $content = ob_get_clean();
        require PROJECT_ROOT . '/views/admin/layouts/main.php';
    }

    public function edit(): void
    {
        $title = 'Cập nhật sản phẩm';
        $error = '';
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?page=product');
            exit;
        }

        try {
            $productDAO = new ProductDAO();
            $product = $productDAO->getById($id);
            if ($product === null) {
                header('Location: index.php?page=product&mess=not_found');
                exit;
            }
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            header('Location: index.php?page=product&mess=load_failed');
            exit;
        }

        ob_start();
        require PROJECT_ROOT . '/views/admin/product/edit.php';
        $content = ob_get_clean();
        require PROJECT_ROOT . '/views/admin/layouts/main.php';
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $title = 'Cập nhật sản phẩm';
        $error = '';
        $id = (int)($_POST['id'] ?? 0);
        $productDAO = new ProductDAO();

        try {
            $product = $productDAO->getById($id);
            if ($product === null) {
                header('Location: index.php?page=product&mess=not_found');
                exit;
            }
        } catch (PDOException $e) {
            header('Location: index.php?page=product&mess=load_failed');
            exit;
        }

        $oldImage = $product->image;
        $newImage = null;
        $folder = PROJECT_ROOT . '/uploads/products';

        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'sku'         => trim($_POST['sku'] ?? ''),
            'slug'        => trim($_POST['slug'] ?? ''),
            'category_id' => $_POST['category_id'] ?? '',
            'brand_id'    => $_POST['brand_id'] ?? '',
            'price'       => $_POST['price'] ?? '0',
            'sale_price'  => $_POST['sale_price'] ?? '',
            'quantity'    => $_POST['quantity'] ?? '0',
            'description' => trim($_POST['description'] ?? ''),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'status'      => $_POST['status'] ?? '1',
        ];

        $error = $this->validateProductData($data, $productDAO, $id);

        if ($error === '') {
            try {
                $newImage = uploadImage($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE], $folder);

                $product->name = $data['name'];
                $product->sku = $data['sku'] !== '' ? $data['sku'] : null;
                $product->slug = $data['slug'] !== '' ? $data['slug'] : $this->makeSlug($data['name']);
                $product->categoryId = (int)$data['category_id'];
                $product->brandId = $data['brand_id'] !== '' ? (int)$data['brand_id'] : null;
                $product->price = (float)$data['price'];
                $product->salePrice = $data['sale_price'] !== '' ? (float)$data['sale_price'] : null;
                $product->quantity = (int)$data['quantity'];
                $product->description = $data['description'] !== '' ? $data['description'] : null;
                $product->isFeatured = $data['is_featured'];
                $product->status = (int)$data['status'];
                $product->image = $newImage !== null ? $newImage : $oldImage;

                if ($productDAO->update($product)) {
                    if ($newImage !== null && $oldImage !== null && $newImage !== $oldImage) {
                        deleteImage($oldImage, $folder);
                    }
                    header('Location: ' . BASE_URL . '/admin/index.php?page=product&mess=updated');
                    exit;
                }
                $error = 'Cập nhật sản phẩm không thành công.';
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            } catch (PDOException $e) {
                $error = 'Không thể cập nhật dữ liệu.';
            }

            if ($newImage !== null) {
                deleteImage($newImage, $folder);
            }
            $product->image = $oldImage;
        }

        $categories = $brands = [];
        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error .= ' Không thể tải dữ liệu danh mục, thương hiệu.';
        }

        ob_start();
        require PROJECT_ROOT . '/views/admin/product/edit.php';
        $content = ob_get_clean();
        require PROJECT_ROOT . '/views/admin/layouts/main.php';
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?page=product&mess=invalid_id');
            exit;
        }

        $productDAO = new ProductDAO();
        try {
            $product = $productDAO->getById($id);
            if ($product === null) {
                header('Location: index.php?page=product&mess=not_found');
                exit;
            }
            if ($productDAO->delete($id)) {
                deleteImage($product->image, PROJECT_ROOT . '/uploads/products');
                header('Location: index.php?page=product&mess=deleted');
                exit;
            }
            header('Location: index.php?page=product&mess=delete_failed');
            exit;
        } catch (PDOException $e) {
            header('Location: index.php?page=product&mess=fk_error');
            exit;
        }
    }

    private function validateProductData(array $data, ProductDAO $productDAO, ?int $excludeId): string
    {
        if ($data['name'] === '') {
            return 'Tên sản phẩm không được để trống.';
        }
        if (mb_strlen($data['name']) > 200) {
            return 'Tên sản phẩm không vượt quá 200 ký tự.';
        }
        if ($data['sku'] !== '') {
            if (mb_strlen($data['sku']) > 50) {
                return 'Mã SKU tối đa 50 ký tự.';
            }
            if ($productDAO->existsBySku($data['sku'], $excludeId)) {
                return 'Mã SKU đã tồn tại.';
            }
        }
        if ($data['slug'] !== '') {
            if (mb_strlen($data['slug']) > 250) {
                return 'Slug tối đa 250 ký tự.';
            }
            if ($productDAO->existsBySlug($data['slug'], $excludeId)) {
                return 'Slug đã tồn tại.';
            }
        }
        if ((int)$data['category_id'] <= 0) {
            return 'Vui lòng chọn danh mục hợp lệ.';
        }
        if ($data['brand_id'] !== '' && (int)$data['brand_id'] <= 0) {
            return 'Thương hiệu không hợp lệ.';
        }
        if (!is_numeric($data['price']) || (float)$data['price'] < 0) {
            return 'Giá bán không hợp lệ.';
        }
        if ($data['sale_price'] !== '' && (!is_numeric($data['sale_price']) || (float)$data['sale_price'] < 0 || (float)$data['sale_price'] >= (float)$data['price'])) {
            return 'Giá khuyến mãi không hợp lệ.';
        }
        if (!is_numeric($data['quantity']) || (int)$data['quantity'] < 0) {
            return 'Số lượng tồn kho không hợp lệ.';
        }
        if (!in_array((string)$data['status'], ['0', '1'], true)) {
            return 'Trạng thái không hợp lệ.';
        }
        return '';
    }

    private function makeSlug(string $text): string
    {
        $slug = mb_strtolower(trim($text), 'UTF-8');
        $slug = preg_replace('/[^a-z0-9]+/u', '-', $slug);
        return trim($slug, '-') ?: ('san-pham-' . time());
    }
}