<?php
include "db.php";
$msg = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $name  = $conn->real_escape_string($_POST["name"]);
    $price = (float)$_POST["price"];
    $image = $conn->real_escape_string($_POST["image"]);

    $sql = "INSERT INTO products (name, price, image) VALUES ('$name',$price,'$image')";
    if($conn->query($sql)){
        $msg = "✅ Product added successfully!";
    } else{
        $msg = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product</title>
<style>
body{font-family:Arial;padding:20px;background:#f2f2f2;}
header{background:#061b30;color:white;padding:15px 40px;display:flex;justify-content:space-between;align-items:center;}
header h1{font-size:24px;}
nav a{color:white;text-decoration:none;margin-left:20px;font-weight:bold;}
nav a:hover{color:#f1c40f;}
form{background:white;padding:20px;border-radius:10px;max-width:400px;margin:auto;box-shadow:0 0 10px rgba(0,0,0,0.1);}
input,button{display:block;width:100%;margin:10px 0;padding:10px;}
button{background:#28a745;color:white;border:none;border-radius:6px;cursor:pointer;}
.msg{text-align:center;font-weight:bold;margin-bottom:10px;}
</style>
</head>
<body>
<header>
<h1>MyStore</h1>
  <nav>
<a href="index.php">Home</a>
<a href="ecommerce.php">Shop</a>
  <a href="cart.php">Cart</a>
  <a href="add_product.php">Add Product</a>
  <a href="contact.php">For Enqueries</a>
  </nav>
  </header>
<form method="POST">
<h2>Add Product</h2>
<div class="msg"><?= $msg ?></div>
<input type="text" name="name" placeholder="Product Name" required>
<input type="number" name="price" placeholder="Price (₹)" required>
<input type="text" name="image" placeholder="Image Path (e.g., images/laptop.jpg)" required>
<button type="submit">Add Product</button>
</form>
</body>
</html>
