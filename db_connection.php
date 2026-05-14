<?php

$conn = mysqli_connect("localhost", "root", "", "bakery_shop");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>