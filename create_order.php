<?php
require "config/database.php";
require "classes/order.php";

$db = (new Database())->getConnection();
$order = new Order($db);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order->create($_POST['customer_id'], $_POST['order_date'], $_POST['status'], $_POST['total_amount'], $_POST['delivery_date']);
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Order</title>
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
    <h2>Add Order</h2>
    <form method="POST">
        Customer ID: <input type="text" name="customer_id" required><br>
        Order Date: <input type="date" name="order_date" required><br>
        Status: 
        <select name="status" required>
            <option value="">Select Status</option>
            <option value="Pending">Pending</option>
            <option value="Shipped">Shipped</option>
            <option value="Delivered">Delivered</option>
            <option value="Cancelled">Cancelled</option>
        </select><br>
        Total Amount: <input type="number" name="total_amount" step="0.01" min="0" required><br>
        Delivery Date: <input type="date" name="delivery_date"><br>
        <button type="submit">Save Order</button>
    </form>
    <a href="index.php">← Back to Main Page</a>
</body>
</html>