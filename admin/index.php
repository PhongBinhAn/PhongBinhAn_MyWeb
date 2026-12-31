<?php
if (!defined('PROJECT_ROOT')) {
    define('PROJECT_ROOT', dirname(__DIR__));
}
if (!defined('BASE_URL')) {
    define('BASE_URL', '/PhongBinhAn_MyWeb');
}
require_once __DIR__ . "/../controllers/admin/DashboardController.php";
require_once __DIR__ . "/../controllers/admin/CategoryController.php";
require_once __DIR__ . "/../controllers/admin/BrandController.php";
require_once __DIR__ . "/../controllers/admin/ProductController.php";
require_once __DIR__ . "/../controllers/admin/UserController.php";

$page   = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

$controllers = [
    "dashboard" => DashboardController::class,
    "category"  => CategoryController::class,
    "brand"     => BrandController::class,
    "product"   => ProductController::class,
    "user"      => UserController::class,
];

if (!isset($controllers[$page])) {
    http_response_code(404);
    exit("Trang không tồn tại.");
}

$controller = new ($controllers[$page])();
$allowed    = ["index", "create", "store", "edit", "update", "delete"];

if (!in_array($action, $allowed, true) || !method_exists($controller, $action)) {
    http_response_code(404);
    exit("Hành động không tồn tại.");
}

$controller->{$action}();
