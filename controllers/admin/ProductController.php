<?php
require_once __DIR__ . "/../../dao/ProductDAO.php";

class ProductController
{
    public function index(): void
    {
        $title = "Quản lý sản phẩm giày";
        $products = [];
        $error = "";
        try {
            $products = (new ProductDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách sản phẩm.";
        }
        ob_start();
        require __DIR__ . "/../../views/admin/product/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
    public function getById(int $id): ?Product
{
    $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN brands b ON p.brand_id = b.id
            WHERE p.id = :id
            LIMIT 1";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute(["id" => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $this->mapRow($row) : null;
}

public function insert(Product $p): bool
{
    $sql = "INSERT INTO products (
                category_id, brand_id, sku, name, slug,
                price, sale_price, quantity, image, description,
                is_featured, status
            ) VALUES (
                :category_id, :brand_id, :sku, :name, :slug,
                :price, :sale_price, :quantity, :image, :description,
                :is_featured, :status
            )";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        "category_id" => $p->categoryId,
        "brand_id"    => $p->brandId,
        "sku"         => $p->sku,
        "name"        => $p->name,
        "slug"        => $p->slug,
        "price"       => $p->price,
        "sale_price"  => $p->salePrice,
        "quantity"    => $p->quantity,
        "image"       => $p->image,
        "description" => $p->description,
        "is_featured" => $p->isFeatured,
        "status"      => $p->status,
    ]);
}

public function update(Product $p): bool
{
    $sql = "UPDATE products SET
                category_id = :category_id,
                brand_id    = :brand_id,
                sku         = :sku,
                name        = :name,
                slug        = :slug,
                price       = :price,
                sale_price  = :sale_price,
                quantity    = :quantity,
                image       = :image,
                description = :description,
                is_featured = :is_featured,
                status      = :status
            WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        "id"          => $p->id,
        "category_id" => $p->categoryId,
        "brand_id"    => $p->brandId,
        "sku"         => $p->sku,
        "name"        => $p->name,
        "slug"        => $p->slug,
        "price"       => $p->price,
        "sale_price"  => $p->salePrice,
        "quantity"    => $p->quantity,
        "image"       => $p->image,
        "description" => $p->description,
        "is_featured" => $p->isFeatured,
        "status"      => $p->status,
    ]);
}

public function delete(int $id): bool
{
    $sql = "DELETE FROM products WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute(["id" => $id]);
    return $stmt->rowCount() > 0;
}
}
