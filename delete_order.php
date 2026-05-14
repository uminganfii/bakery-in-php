<?php
include 'db_connection.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM orders WHERE id=$id");

header("Location: index.php");
?>