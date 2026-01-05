<?php
include "db.php";
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if(!$data || !isset($data["customer"], $data["cart"])){
    echo json_encode(["status"=>"error","message"=>"No data received"]);
    exit;
}

$cust = $data["customer"];
$cart = $data["cart"];

$name = $conn->real_escape_string($cust["name"]);
$email = $conn->real_escape_string($cust["email"]);
$phone = $conn->real_escape_string($cust["phone"]);
$address = $conn->real_escape_string($cust["address"]);

$total=0;
foreach($cart as $item){
    $total += $item["price"]*$item["qty"];
}

// Insert order
$conn->query("INSERT INTO orders (customer_name, customer_email, phone, address, total) 
              VALUES ('$name','$email','$phone','$address',$total)");
$orderId=$conn->insert_id;

// Insert order items
foreach($cart as $item){
    $pid=$item["id"];
    $qty=$item["qty"];
    $price=$item["price"];
    $conn->query("INSERT INTO order_items (order_id, product_id, qty, price) 
                  VALUES ($orderId,$pid,$qty,$price)");
}

echo json_encode(["status"=>"success","message"=>"Order placed successfully!","order_id"=>$orderId]);
?>
