<?php
require "config/database.php";
require "classes/order_items.php";

$db = (new Database())->getConnection();
$orderItem = new OrderItem($db);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderItem->create($_POST['order_id'], $_POST['product_id'], $_POST['quantity'], $_POST['subtotal']);
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Order Item</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        form { max-width: 500px; }
        input, textarea, select { 
            width: 100%; 
            padding: 8px; 
            margin: 5px 0 15px 0; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }
        button { 
            background-color: #28a745; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        button:hover { background-color: #218838; }
        a { 
            display: inline-block; 
            margin-top: 10px; 
            color: #007bff; 
            text-decoration: none; 
        }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h2>Add Order Item</h2>
    <form method="POST">
        Order ID: <input type="number" name="order_id" min="1" required><br>
        Product ID: <input type="number" name="product_id" min="1" required><br>
        Quantity: <input type="number" name="quantity" min="1" required><br>
        Subtotal: <input type="number" name="subtotal" step="0.01" min="0" required><br>
        <button type="submit">Save Order Item</button>
    </form>
    <a href="index.php">← Back to Main Page</a>
</body>
</html>