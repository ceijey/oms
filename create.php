<?php
require "config/database.php";
require "classes/customer.php";

$db = (new Database())->getConnection();
$customer = new Customer($db);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer->create($_POST['full_name'], $_POST['email'], $_POST['phone'], $_POST['address']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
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
    <h2>Add Customer</h2>
    <form method="POST">
        Name: <input type="text" name="full_name" required><br>
        Email: <input type="email" name="email" required><br>
        Phone: <input type="text" name="phone"><br>
        Address: <textarea name="address"></textarea><br>
        <button type="submit">Save</button>
    </form>
    <a href="index.php">Back</a>
</body>
</html>