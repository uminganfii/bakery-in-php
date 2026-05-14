<?php
include 'db_connection.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM orders WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $customer = $_POST['customer_name'];
    $product = $_POST['product'];
    $quantity = $_POST['quantity'];

    mysqli_query($conn, "UPDATE orders 
    SET customer_name='$customer',
    product='$product',
    quantity='$quantity'
    WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Order</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="form-box">
        <h2>Update Order</h2>

        <form method="POST">

            <input type="text" name="customer_name"
            value="<?php echo $row['customer_name']; ?>">

            <select name="product">
                <option><?php echo $row['product']; ?></option>
                <option>Bread</option>
                <option>Cake</option>
                <option>Donut</option>
                <option>Croissant</option>
            </select>

            <input type="number" name="quantity"
            value="<?php echo $row['quantity']; ?>">

            <button type="submit" name="update">Update</button>

        </form>
    </div>

</div>

</body>
</html>