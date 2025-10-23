<?php
require "config/database.php";
require "classes/order.php";

$db = (new Database())->getConnection();
$order = new Order($db);

$id = $_GET['id'];
$order->delete($id);

header("Location:index.php");
exit;
?>