<?php
class OrderItem {
    private $conn;
    private $table = "order_items";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create($order_id, $product_id, $quantity, $subtotal) {
        $sql = "INSERT INTO {$this->table} (order_id, product_id, quantity, subtotal) 
                VALUES (:order_id, :product_id, :quantity, :subtotal)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":order_id" => $order_id,
            ":product_id" => $product_id,
            ":quantity" => $quantity,
            ":subtotal" => $subtotal
        ]);
    }

    // Read all
    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY order_item_id ASC");
        $stmt->execute();
        return $stmt;
    }

    // Read single
    public function readOne($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE order_item_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update
    public function update($id, $order_id, $product_id, $quantity, $subtotal) {
        $sql = "UPDATE {$this->table} 
                SET order_id = :order_id, product_id = :product_id, quantity = :quantity, subtotal = :subtotal 
                WHERE order_item_id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":order_id" => $order_id,
            ":product_id" => $product_id,
            ":quantity" => $quantity,
            ":subtotal" => $subtotal
        ]);
    }

    // Delete
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE order_item_id = ?");
        return $stmt->execute([$id]);
    }
}
?>