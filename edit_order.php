<?php
require "config/database.php";
require "classes/order.php";

$db = (new Database())->getConnection();
$orderObj = new Order($db);

$id = $_GET['id'];
$order = $orderObj->readOne($id);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderObj->update($id, $_POST['customer_id'], $_POST['order_date'], $_POST['status'], $_POST['total_amount'], $_POST['delivery_date']);
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Order</title>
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
            background-color: #007bff; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        button:hover { background-color: #0056b3; }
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
    <h2>Edit Order</h2>
    <form method="POST">
        Customer ID: <input type="text" name="customer_id" value="<?= htmlspecialchars($order['customer_id']) ?>" required><br>
        Order Date: <input type="date" name="order_date" value="<?= htmlspecialchars($order['order_date']) ?>" required><br>
        Status: 
        <select name="status" required>
            <option value="Pending" <?= $order['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Shipped" <?= $order['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
            <option value="Delivered" <?= $order['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
            <option value="Cancelled" <?= $order['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select><br>
        Total Amount: <input type="number" name="total_amount" step="0.01" min="0" value="<?= htmlspecialchars($order['total_amount']) ?>" required><br>
        Delivery Date: <input type="date" name="delivery_date" value="<?= htmlspecialchars($order['delivery_date']) ?>"><br>
        <button type="submit">Update Order</button>
    </form>
    <a href="index.php">← Back to Main Page</a>
</body>
</html>