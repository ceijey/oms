<?php
require "config/database.php";
require "classes/products.php";

$db = (new Database())->getConnection();
$product = new Product($db);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product->create($_POST['product_name'], $_POST['category'], $_POST['price'], $_POST['stock_quantity']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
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
    <h2>Add Product</h2>
    <form method="POST">
        Product Name: <input type="text" name="product_name" required><br>
        Category: 
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Electronics">Electronics</option>
            <option value="Home & Kitchen">Home & Kitchen</option>
            <option value="Fashion">Fashion</option>
            <option value="Books">Books</option>
            <option value="Toys">Toys</option>
        </select><br>
        Price: <input type="number" name="price" step="0.01" min="0" required><br>
        Stock Quantity: <input type="number" name="stock_quantity" min="0" required><br>
        <button type="submit">Save Product</button>
    </form>
    <a href="index.php">← Back to Main Page</a>
</body>
</html>