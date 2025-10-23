<?php
require "config/database.php";
require "classes/products.php";

$db = (new Database())->getConnection();
$product = new Product($db);

$id = $_GET['id'];
$product->delete($id);

header("Location: index.php");
exit;
?>