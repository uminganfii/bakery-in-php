<?php
include 'db_connection.php';

$customer = $_POST['customer_name'];
$product = $_POST['product'];
$quantity = $_POST['quantity'];

$query = "INSERT INTO orders(customer_name, product, quantity)
VALUES('$customer', '$product', '$quantity')";

mysqli_query($conn, $query);

header("Location: index.php");
?>