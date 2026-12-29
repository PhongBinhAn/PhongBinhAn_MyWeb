<?php
require_once __DIR__ . "/../../dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $title = "Quản lý thương hiệu";
        $brands = [];
        $error = "";
        try {
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }
        ob_start();
        require __DIR__ . "/../../views/admin/brand/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm thương hiệu";
        $error = "";
        ob_start();
        require __DIR__ . "/../../views/admin/brand/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); return; }
        $title = "Thêm thương hiệu";
        $error = "";
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 1);
        if ($name === "") {
            $error = "Tên thương hiệu không được để trống.";
        } else {
            try {
                $b = new Brand($name);
                $b->slug = $slug !== "" ? $slug : null;
                $b->description = $description;
                $b->status = $status;
                if ((new BrandDAO())->insert($b)) {
                    header("Location: index.php?page=brand&mess=created");
                    exit;
                }
            } catch (PDOException $e) {
                $error = "Không thể thêm thương hiệu.";
            }
        }
        ob_start();
        require __DIR__ . "/../../views/admin/brand/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $title = "Cập nhật thương hiệu";
        $brand = (new BrandDAO())->getById((int)($_GET["id"] ?? 0));
        if (!$brand) { http_response_code(404); echo "Không tìm thấy thương hiệu."; return; }
        $error = "";
        ob_start();
        require __DIR__ . "/../../views/admin/brand/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); return; }
        $brand = new Brand(trim($_POST["name"] ?? ""));
        $brand->id = (int)($_POST["id"] ?? 0);
        $brand->slug = trim($_POST["slug"] ?? "") ?: null;
        $brand->description = trim($_POST["description"] ?? "");
        $brand->status = (int)($_POST["status"] ?? 1);
        try {
            (new BrandDAO())->update($brand);
            header("Location: index.php?page=brand&mess=updated");
            exit;
        } catch (PDOException $e) {
            $error = "Không thể cập nhật thương hiệu.";
        }
        $title = "Cập nhật thương hiệu";
        ob_start();
        require __DIR__ . "/../../views/admin/brand/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); return; }
        try {
            $ok = (new BrandDAO())->delete((int)($_POST["id"] ?? 0));
            header("Location: index.php?page=brand&mess=" . ($ok ? "deleted" : "delete_failed"));
        } catch (PDOException $e) {
            header("Location: index.php?page=brand&mess=delete_failed");
        }
        exit;
    }
}
