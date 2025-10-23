<?php
require "config/database.php";
require "classes/customer.php";

$db = (new Database())->getConnection();
$customer = new Customer($db);

$id = $_GET['id'];
$customer->delete($id);

header("Location: index.php");
exit;
