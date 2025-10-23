<?php
require "config/database.php";
require "classes/order_items.php";

$db = (new Database())->getConnection();
$orderItem = new OrderItem($db);

$id = $_GET['id'];
$orderItem->delete($id);

header("Location: ../index.php");
exit;
?>