<?php
require_once __DIR__ . "/../../dao/CategoryDAO.php";
require_once __DIR__ . "/../../dao/BrandDAO.php";
require_once __DIR__ . "/../../dao/ProductDAO.php";
require_once __DIR__ . "/../../dao/UserDAO.php";

class DashboardController
{
    public function index(): void
    {
        $title = "Tổng quan - ShoeShop Admin";
        $stats = [
            "categories" => 0,
            "brands" => 0,
            "products" => 0,
            "users" => 0,
        ];
        try {
            $stats["categories"] = count((new CategoryDAO())->getAll());
            $stats["brands"] = count((new BrandDAO())->getAll());
            $stats["products"] = count((new ProductDAO())->getAll());
            $stats["users"] = count((new UserDAO())->getAll());
        } catch (PDOException $e) {
            $error = "Chưa kết nối được CSDL myshop. Hãy kiểm tra config/DatabasePDO.php và import database/myshop.sql.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/dashboard.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}
