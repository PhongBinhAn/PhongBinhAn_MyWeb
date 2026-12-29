<?php
require_once __DIR__ . "/../../dao/UserDAO.php";

class UserController
{
    public function index(): void
    {
        $title = "Quản lý người dùng";
        $users = [];
        $error = "";
        try {
            $users = (new UserDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }
        ob_start();
        require __DIR__ . "/../../views/admin/user/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm người dùng";
        $error = "";
        ob_start();
        require __DIR__ . "/../../views/admin/user/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); return; }
        $fullname = trim($_POST["fullname"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = (string)($_POST["password"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $role = trim($_POST["role"] ?? "customer");
        $status = (int)($_POST["status"] ?? 1);
        $error = "";

        if ($fullname === "" || $username === "" || $email === "" || strlen($password) < 6) {
            $error = "Vui lòng nhập đầy đủ thông tin và mật khẩu >= 6 ký tự.";
        } else {
            try {
                $u = new User($fullname, $username, $email);
                $u->phone = $phone;
                $u->address = $address;
                $u->role = $role;
                $u->status = $status;
                if ((new UserDAO())->insert($u, $password)) {
                    header("Location: index.php?page=user&mess=created");
                    exit;
                }
            } catch (PDOException $e) {
                $error = "Không thể thêm người dùng (trùng username hoặc email).";
            }
        }
        $title = "Thêm người dùng";
        ob_start();
        require __DIR__ . "/../../views/admin/user/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $title = "Cập nhật người dùng";
        $user = (new UserDAO())->getById((int)($_GET["id"] ?? 0));
        if (!$user) { http_response_code(404); echo "Không tìm thấy người dùng."; return; }
        $error = "";
        ob_start();
        require __DIR__ . "/../../views/admin/user/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); return; }
        $id = (int)($_POST["id"] ?? 0);
        $u = new User(trim($_POST["fullname"] ?? ""), trim($_POST["username"] ?? ""), trim($_POST["email"] ?? ""));
        $u->id = $id;
        $u->phone = trim($_POST["phone"] ?? "");
        $u->address = trim($_POST["address"] ?? "");
        $u->role = trim($_POST["role"] ?? "customer");
        $u->status = (int)($_POST["status"] ?? 1);
        $newPass = (string)($_POST["password"] ?? "");
        try {
            (new UserDAO())->update($u, $newPass !== "" ? $newPass : null);
            header("Location: index.php?page=user&mess=updated");
            exit;
        } catch (PDOException $e) {
            $error = "Không thể cập nhật người dùng.";
        }
        $user = $u;
        $title = "Cập nhật người dùng";
        ob_start();
        require __DIR__ . "/../../views/admin/user/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); return; }
        try {
            $ok = (new UserDAO())->delete((int)($_POST["id"] ?? 0));
            header("Location: index.php?page=user&mess=" . ($ok ? "deleted" : "delete_failed"));
        } catch (PDOException $e) {
            header("Location: index.php?page=user&mess=delete_failed");
        }
        exit;
    }
}
