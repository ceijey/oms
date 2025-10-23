<?php
require "config/database.php";
require "classes/products.php";

$db = (new Database())->getConnection();
$productObj = new Product($db);

$id = $_GET['id'];
$product = $productObj->readOne($id);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productObj->update($id, $_POST['product_name'], $_POST['category'], $_POST['price'], $_POST['stock_quantity']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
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
    <h2>Edit Product</h2>
    <form method="POST">
        Product Name: <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required><br>
        Category: 
        <select name="category" required>
            <option value="Electronics" <?= $product['category'] == 'Electronics' ? 'selected' : '' ?>>Electronics</option>
            <option value="Home & Kitchen" <?= $product['category'] == 'Home & Kitchen' ? 'selected' : '' ?>>Home & Kitchen</option>
            <option value="Fashion" <?= $product['category'] == 'Fashion' ? 'selected' : '' ?>>Fashion</option>
            <option value="Books" <?= $product['category'] == 'Books' ? 'selected' : '' ?>>Books</option>
            <option value="Toys" <?= $product['category'] == 'Toys' ? 'selected' : '' ?>>Toys</option>
        </select><br>
        Price: <input type="number" name="price" step="0.01" min="0" value="<?= htmlspecialchars($product['price']) ?>" required><br>
        Stock Quantity: <input type="number" name="stock_quantity" min="0" value="<?= htmlspecialchars($product['stock_quantity']) ?>" required><br>
        <button type="submit">Update Product</button>
    </form>
    <a href="index.php">← Back to Main Page</a>
</body>
</html>