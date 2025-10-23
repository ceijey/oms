<?php
class Customer {
    private $conn;
    private $table = "customers";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Generate new Customer ID (CUS-YYMMDD-0001)
    private function generateId() {
        $prefix = "CUS-" . date("ymd") . "-";
        $stmt = $this->conn->prepare("SELECT customer_id FROM {$this->table} WHERE customer_id LIKE ? ORDER BY customer_id DESC LIMIT 1");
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
    public function create($full_name, $email, $phone, $address) {
        $id = $this->generateId();
        $sql = "INSERT INTO {$this->table} (customer_id, full_name, email, contact_number, address) 
                VALUES (:id, :name, :email, :phone, :address)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":name" => $full_name,
            ":email" => $email,
            ":phone" => $phone,
            ":address" => $address
        ]);
    }

    // Read all
    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY customer_id ASC");
        $stmt->execute();
        return $stmt;
    }

    // Read single
    public function readOne($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE customer_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update
    public function update($id, $full_name, $email, $phone, $address) {
        $sql = "UPDATE {$this->table} 
                SET full_name = :name, email = :email, contact_number = :phone, address = :address 
                WHERE customer_id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":name" => $full_name,
            ":email" => $email,
            ":phone" => $phone,
            ":address" => $address
        ]);
    }

    // Delete
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE customer_id = ?");
        return $stmt->execute([$id]);
    }
}
