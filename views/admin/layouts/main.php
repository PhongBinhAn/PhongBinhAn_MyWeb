<!DOCTYPE html>
<html lang="vi">
<head>Lập trình web 1- PHP&MySQL – Lab 6
Tài liệu dành cho sinh viên thực hành | 2026 | Trang 13
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">
<title><?= $title ?? "MyShop Admin" ?></title>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.
min.css">
</head>
<body class="d-flex flex-column min-vh-100">
<?php require __DIR__ . "/header.php"; ?>
<div class="container-fluid flex-grow-1">
<div class="row h-100">
<aside class="col-md-3 col-lg-2 bg-light border-end p-0">
<?php require __DIR__ . "/sidebar.php"; ?>
</aside>
<main class="col-md-9 col-lg-10 p-4">
<?= $content ?? "" ?>
</main>
</div>
</div>
<?php require __DIR__ . "/footer.php"; ?>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bu
ndle.min.js">
</script>
</body>
</html>