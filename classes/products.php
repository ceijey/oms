<?php
class Product {
    private $conn;
    private $table = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Generate new Product ID (PROD-YYMMDD-0001)
    private function generateId() {
        $prefix = "PROD-" . date("ymd") . "-";
        $stmt = $this->conn->prepare("SELECT product_id FROM {$this->table} WHERE product_id LIKE ? ORDER BY product_id DESC LIMIT 1");
        $stmt->execute([$prefix . "%"]);
        $lastId = $stmt->fetchColumn();

        if ($lastId) {
            $num = (int)substr($lastId, -4) + 1;
        } else {
            $num = 1;
        }
        return $prefix . str_pad($num, 4, "0", STR_PAD_LEFT);
    }

    // Create
    public function create($product_name, $category, $price, $stock_quantity) {
        $id = $this->generateId();
        $sql = "INSERT INTO {$this->table} (product_id, product_name, category, price, stock_quantity) 
                VALUES (:id, :product_name, :category, :price, :stock_quantity)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":product_name" => $product_name,
            ":category" => $category,
            ":price" => $price,
            ":stock_quantity" => $stock_quantity
        ]);
    }

    // Read all
    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY product_id ASC");
        $stmt->execute();
        return $stmt;
    }

    // Read single
    public function readOne($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE product_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update
    public function update($id, $product_name, $category, $price, $stock_quantity) {
        $sql = "UPDATE {$this->table} 
                SET product_name = :product_name, category = :category, price = :price, stock_quantity = :stock_quantity 
                WHERE product_id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":product_name" => $product_name,
            ":category" => $category,
            ":price" => $price,
            ":stock_quantity" => $stock_quantity
        ]);
    }

    // Delete
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE product_id = ?");
        return $stmt->execute([$id]);
    }
}
?>