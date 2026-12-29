<?php
require_once __DIR__ . "/../../dao/CategoryDAO.php";

class CategoryController
{
    public function index(): void
    {
        $title = "Quản lý danh mục";
        $categories = [];
        $error = "";
        try {
            $categories = (new CategoryDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm danh mục";
        $error = "";
        ob_start();
        require __DIR__ . "/../../views/admin/category/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $title = "Thêm danh mục";
        $error = "";
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 1);

        if ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                $cat = new Category($name);
                $cat->slug = $slug !== "" ? $slug : null;
                $cat->description = $description;
                $cat->status = $status;
                if ((new CategoryDAO())->insert($cat)) {
                    header("Location: index.php?page=category&mess=created");
                    exit;
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm danh mục (có thể trùng Slug).";
            }
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $title = "Cập nhật danh mục";
        $id = (int)($_GET["id"] ?? 0);
        $error = "";
        $category = null;
        try {
            $category = (new CategoryDAO())->getById($id);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }
        if (!$category) {
            http_response_code(404);
            echo "Danh mục không tồn tại.";
            return;
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }
        $title = "Cập nhật danh mục";
        $id = (int)($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 1);
        $error = "";

        $category = new Category($name);
        $category->id = $id;
        $category->slug = $slug !== "" ? $slug : null;
        $category->description = $description;
        $category->status = $status;

        if ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } else {
            try {
                if ((new CategoryDAO())->update($category)) {
                    header("Location: index.php?page=category&mess=updated");
                    exit;
                }
                $error = "Cập nhật không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật danh mục.";
            }
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }
        $id = (int)($_POST["id"] ?? 0);
        try {
            if ((new CategoryDAO())->delete($id)) {
                header("Location: index.php?page=category&mess=deleted");
            } else {
                header("Location: index.php?page=category&mess=delete_failed");
            }
        } catch (PDOException $e) {
            header("Location: index.php?page=category&mess=delete_failed");
        }
        exit;
    }
}
