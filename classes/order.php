<?php
class Order {
    private $conn;
    private $table = "orders";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Generate new Order ID (ORD-YYMMDD-0001)
    private function generateId() {
        $prefix = "ORD-" . date("ymd") . "-";
        $stmt = $this->conn->prepare("SELECT order_id FROM {$this->table} WHERE order_id LIKE ? ORDER BY order_id DESC LIMIT 1");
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
    public function create($customer_id, $order_date, $status, $total_amount, $delivery_date) {
        $id = $this->generateId();
        $sql = "INSERT INTO {$this->table} (order_id, customer_id, order_date, status, total_amount, delivery_date) 
                VALUES (:id, :customer_id, :order_date, :status, :total_amount, :delivery_date)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":customer_id" => $customer_id,
            ":order_date" => $order_date,
            ":status" => $status,
            ":total_amount" => $total_amount,
            ":delivery_date" => $delivery_date
        ]);
    }

    // Read all
    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY order_date DESC");
        $stmt->execute();
        return $stmt;
    }

    // Read single
    public function readOne($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE order_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update
    public function update($id, $customer_id, $order_date, $status, $total_amount, $delivery_date) {
        $sql = "UPDATE {$this->table} 
                SET customer_id = :customer_id, order_date = :order_date, status = :status, 
                    total_amount = :total_amount, delivery_date = :delivery_date 
                WHERE order_id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":customer_id" => $customer_id,
            ":order_date" => $order_date,
            ":status" => $status,
            ":total_amount" => $total_amount,
            ":delivery_date" => $delivery_date
        ]);
    }

    // Delete
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE order_id = ?");
        return $stmt->execute([$id]);
    }
}
?>