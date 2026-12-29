<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(?int $categoryId = null, ?string $keyword = null): array
    {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE 1=1";
        $params = [];

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= " AND p.category_id = :category_id";
            $params["category_id"] = $categoryId;
        }

        if ($keyword !== null && $keyword !== "") {
            $sql .= " AND (p.name LIKE :kw OR p.sku LIKE :kw)";
            $params["kw"] = "%" . $keyword . "%";
        }

        $sql .= " ORDER BY p.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = $this->mapRow($row);
        }
        return $list;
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

    private function mapRow(array $row): Product
    {
        $p = new Product();
        $p->id = (int)$row["id"];
        $p->categoryId = isset($row["category_id"]) ? (int)$row["category_id"] : null;
        $p->brandId = isset($row["brand_id"]) ? (int)$row["brand_id"] : null;
        $p->sku = $row["sku"] ?? "";
        $p->name = $row["name"] ?? "";
        $p->slug = $row["slug"] ?? "";
        $p->price = (float)($row["price"] ?? 0);
        $p->salePrice = isset($row["sale_price"]) && $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
        $p->quantity = (int)($row["quantity"] ?? 0);
        $p->image = $row["image"] ?? "";
        $p->description = $row["description"] ?? "";
        $p->isFeatured = (int)($row["is_featured"] ?? 0);
        $p->status = (int)($row["status"] ?? 1);
        $p->categoryName = $row["category_name"] ?? null;
        $p->brandName = $row["brand_name"] ?? null;
        return $p;
    }
}