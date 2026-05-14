<?php

$products = [

    [
        "name" => "Classic Bread",
        "price" => 80,
        "rating" => 4.8,
        "ingredients" => "Flour, Butter, Milk, Yeast",
        "allergies" => "Gluten, Dairy",
        "image" => "image/Classic-Sandwich-Bread.avif"
    ],

    [
        "name" => "Chocolate Cake",
        "price" => 450,
        "rating" => 5.0,
        "ingredients" => "Chocolate, Flour, Eggs, Butter",
        "allergies" => "Eggs, Dairy, Gluten",
        "image" => "image/cake.avif"
    ],

    [
        "name" => "Donuts",
        "price" => 45,
        "rating" => 4.7,
        "ingredients" => "Flour, Sugar, Milk",
        "allergies" => "Gluten, Dairy",
        "image" => "image/Donut.png"
    ],

    [
        "name" => "Croissant",
        "price" => 120,
        "rating" => 4.9,
        "ingredients" => "Butter, Flour, Yeast",
        "allergies" => "Gluten, Dairy",
        "image" => "image/croissant.jpg"
    ],

    [
        "name" => "Blueberry Muffin",
        "price" => 95,
        "rating" => 4.6,
        "ingredients" => "Blueberries, Flour, Sugar, Milk",
        "allergies" => "Gluten, Dairy",
        "image" => "image/blueberry-muffins.jpg"
    ],

    [
        "name" => "Cinnamon Roll",
        "price" => 110,
        "rating" => 4.9,
        "ingredients" => "Cinnamon, Flour, Butter",
        "allergies" => "Gluten, Dairy",
        "image" => "image/cinnamon.avif"
    ],

    [
        "name" => "Cheese Bread",
        "price" => 90,
        "rating" => 4.5,
        "ingredients" => "Cheese, Flour, Butter",
        "allergies" => "Dairy, Gluten",
        "image" => "image/cheesebread.jpg"
    ],

    [
        "name" => "Macarons",
        "price" => 150,
        "rating" => 5.0,
        "ingredients" => "Almond Flour, Sugar, Cream",
        "allergies" => "Nuts, Dairy",
        "image" => "image/maca.avif"
    ],

    [
        "name" => "Strawberry Tart",
        "price" => 130,
        "rating" => 4.8,
        "ingredients" => "Strawberries, Cream, Flour",
        "allergies" => "Dairy, Gluten",
        "image" => "image/strawberry.jpg"
    ],

    [
        "name" => "Banana Bread",
        "price" => 100,
        "rating" => 4.7,
        "ingredients" => "Banana, Flour, Butter, Eggs",
        "allergies" => "Eggs, Dairy, Gluten",
        "image" => "image/banana.jpg"
    ]

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sweet Crumbs Bakery</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#fff8f0;
}

/* HERO */

.hero{
    height:300px;
    background:url('https://images.unsplash.com/photo-1517433670267-08bbd4be890f?q=80&w=1200&auto=format&fit=crop') center/cover;
    display:flex;
    justify-content:center;
    align-items:center;
}

.overlay{
    background:rgba(0,0,0,0.5);
    padding:30px;
    border-radius:15px;
    color:white;
    text-align:center;
}

.overlay h1{
    font-size:45px;
}

.overlay p{
    margin-top:10px;
    font-size:18px;
}

/* PRODUCTS */

.products{
    padding:50px;
}

.products h2{
    text-align:center;
    margin-bottom:40px;
    font-size:35px;
    color:#5a2d0c;
}

.product-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

.card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card-content{
    padding:20px;
}

.card h3{
    color:#5a2d0c;
    margin-bottom:10px;
}

.rating{
    color:gold;
    margin-bottom:10px;
    font-weight:bold;
}

.ingredients,
.allergies{
    font-size:14px;
    margin-bottom:8px;
    color:#444;
}

.price{
    display:block;
    font-size:22px;
    color:#d2691e;
    font-weight:bold;
    margin:15px 0;
}

/* QUANTITY */

.quantity-box{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:15px;
}

.quantity-box button{
    width:35px;
    height:35px;
    border:none;
    border-radius:8px;
    background:#5a2d0c;
    color:white;
    font-size:18px;
    cursor:pointer;
}

.quantity-box span{
    font-size:18px;
    font-weight:bold;
}

/* ADD BUTTON */

.add-btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#d2691e;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.add-btn:hover{
    background:#a0522d;
}

/* FLOATING CART */

.floating-cart{
    position:fixed;
    right:20px;
    bottom:20px;
    background:#5a2d0c;
    color:white;
    padding:15px 20px;
    border-radius:50px;
    font-size:20px;
    cursor:pointer;
    z-index:999;
}

/* CART */

.cart-sidebar{
    position:fixed;
    top:0;
    right:-450px;
    width:450px;
    height:100%;
    background:white;
    box-shadow:-5px 0 15px rgba(0,0,0,0.2);
    padding:20px;
    transition:0.4s;
    overflow-y:auto;
}

.cart-sidebar.active{
    right:0;
}

.cart-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.cart-header button{
    background:red;
    color:white;
    border:none;
    padding:8px 12px;
    cursor:pointer;
    border-radius:8px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

.grand-total{
    margin-top:20px;
    color:#5a2d0c;
}

.checkout-form{
    margin-top:20px;
}

.checkout-form input{
    width:100%;
    padding:12px;
    margin-bottom:10px;
    border:1px solid #ccc;
    border-radius:8px;
}

.checkout-btn{
    width:100%;
    padding:12px;
    border:none;
    background:#28a745;
    color:white;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

</style>

</head>

<body>

<header class="hero">

    <div class="overlay">

        <h1>🥐 Sweet Crumbs Bakery</h1>

        <p>Fresh Bread • Fresh Pastries • Fresh Happiness</p>

    </div>

</header>

<section class="products">

    <h2>Our Bakery Menu</h2>

    <div class="product-container">

        <?php foreach($products as $index => $product){ ?>

        <div class="card">

            <img src="<?php echo $product['image']; ?>">

            <div class="card-content">

                <h3><?php echo $product['name']; ?></h3>

                <div class="rating">
                    ⭐ <?php echo $product['rating']; ?>/5
                </div>

                <div class="ingredients">
                    🥖 Ingredients:
                    <?php echo $product['ingredients']; ?>
                </div>

                <div class="allergies">
                    ⚠️ Allergies:
                    <?php echo $product['allergies']; ?>
                </div>

                <span class="price">
                    💰 ₱<?php echo $product['price']; ?>
                </span>

                <!-- QUANTITY -->

                <div class="quantity-box">

                    <button onclick="changeProductQty(<?php echo $index; ?>,-1)">
                        -
                    </button>

                    <span id="qty-<?php echo $index; ?>">1</span>

                    <button onclick="changeProductQty(<?php echo $index; ?>,1)">
                        +
                    </button>

                </div>

                <!-- ADD TO CART -->

                <button class="add-btn" onclick="addToCart(
                    '<?php echo $product['name']; ?>',
                    <?php echo $product['price']; ?>,
                    <?php echo $index; ?>
                )">

                    🛒 Add to Cart

                </button>

            </div>

        </div>

        <?php } ?>

    </div>

</section>

<!-- FLOATING CART -->

<div class="floating-cart" onclick="toggleCart()">

    🛒 <span id="cart-count">0</span>

</div>

<!-- CART -->

<div class="cart-sidebar" id="cartSidebar">

    <div class="cart-header">

        <h2>Your Cart</h2>

        <button onclick="toggleCart()">✖</button>

    </div>

    <table id="cartTable">

        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Total</th>
            <th></th>
        </tr>

    </table>

    <h3 class="grand-total">

        Total: ₱<span id="grandTotal">0</span>

    </h3>

    <div class="checkout-form">

        <input type="text" placeholder="Customer Name">

        <input type="text" placeholder="Address">

        <input type="text" placeholder="Phone Number">

        <button class="checkout-btn">
            Checkout
        </button>

    </div>

</div>

<script>

let cart = [];
let quantities = {};

function changeProductQty(index,value){

    if(!quantities[index]){
        quantities[index] = 1;
    }

    quantities[index] += value;

    if(quantities[index] < 1){
        quantities[index] = 1;
    }

    document.getElementById("qty-"+index).innerText =
    quantities[index];
}

function addToCart(name,price,index){

    let qty = quantities[index] || 1;

    let existing = cart.find(item => item.name === name);

    if(existing){

        existing.quantity += qty;

    } else {

        cart.push({
            name:name,
            price:price,
            quantity:qty
        });

    }

    displayCart();
}

function displayCart(){

    let table = document.getElementById("cartTable");

    table.innerHTML = `
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Total</th>
        <th></th>
    </tr>
    `;

    let grandTotal = 0;
    let totalItems = 0;

    cart.forEach((item,index)=>{

        let total = item.price * item.quantity;

        grandTotal += total;

        totalItems += item.quantity;

        table.innerHTML += `

        <tr>

            <td>${item.name}</td>

            <td>

                <button onclick="changeQty(${index},-1)">-</button>

                ${item.quantity}

                <button onclick="changeQty(${index},1)">+</button>

            </td>

            <td>₱${total}</td>

            <td>

                <button onclick="removeItem(${index})">

                    ❌

                </button>

            </td>

        </tr>

        `;
    });

    document.getElementById("grandTotal").innerText =
    grandTotal;

    document.getElementById("cart-count").innerText =
    totalItems;
}

function changeQty(index,value){

    cart[index].quantity += value;

    if(cart[index].quantity <= 0){

        cart.splice(index,1);

    }

    displayCart();
}

function removeItem(index){

    cart.splice(index,1);

    displayCart();
}

function toggleCart(){

    document.getElementById("cartSidebar")
    .classList.toggle("active");

}

</script>

</body>

</html>