<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart</title>
<style>
body{font-family:Arial;padding:20px;}
header{background:#061b30;color:white;padding:15px 40px;display:flex;justify-content:space-between;align-items:center;}
header h1{font-size:24px;}
nav a{color:white;text-decoration:none;margin-left:20px;font-weight:bold;}
nav a:hover{color:#f1c40f;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #ddd;padding:10px;text-align:center;}
th{background:#f4f4f4;}
img{width:60px;}
input[type=number]{width:60px;}
button{padding:5px 10px;margin:2px;cursor:pointer;}
.total{font-weight:bold;font-size:18px;margin-top:20px;}
</style>
</head>
<body>
<header>
<h1>My Store</h1>
<nav>
<a href="index.php">Home</a>
<a href="ecommerce.php">Shop</a>
<a href="cart.php">Cart</a>
<a href="add_product.php">Add Product</a>
<a href="contact.php">For Enqueries</a>
</nav>
</header>
<h2>Your Shopping Cart</h2>
<table id="cartTable">
<thead>
<tr>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Action</th>
</tr>
</thead>
<tbody></tbody>
</table>
<div class="total" id="totalPrice"></div>
<button id="checkoutBtn">Place Order</button>
<a href="ecommerce.html">⬅ Continue Shopping</a>

<script>
let cart=JSON.parse(localStorage.getItem("cart"))||[];
const tbody=document.querySelector("#cartTable tbody");
const totalPriceEl=document.getElementById("totalPrice");

function renderCart(){
    tbody.innerHTML="";
    let total=0;
    if(cart.length===0){
        tbody.innerHTML="<tr><td colspan='6'>Your cart is empty.</td></tr>";
        totalPriceEl.innerText="";
        return;
    }
    cart.forEach((item,index)=>{
        let subtotal=item.price*item.qty;
        total+=subtotal;
        tbody.innerHTML+=`
            <tr>
                <td><img src="${item.image}" alt=""></td>
                <td>${item.name}</td>
                <td>₹${item.price}</td>
                <td><input type="number" min="1" value="${item.qty}" data-index="${index}" class="qtyInput"></td>
                <td>₹${subtotal}</td>
                <td><button class="removeBtn" data-index="${index}">Remove</button></td>
            </tr>
        `;
    });
    totalPriceEl.innerText="Total: ₹"+total;

    document.querySelectorAll(".qtyInput").forEach(input=>{
        input.addEventListener("change",(e)=>{
            let idx=e.target.dataset.index;
            let val=parseInt(e.target.value);
            if(val<1) val=1;
            cart[idx].qty=val;
            localStorage.setItem("cart",JSON.stringify(cart));
            renderCart();
        });
    });

    document.querySelectorAll(".removeBtn").forEach(btn=>{
        btn.addEventListener("click",(e)=>{
            let idx=e.target.dataset.index;
            cart.splice(idx,1);
            localStorage.setItem("cart",JSON.stringify(cart));
            renderCart();
        });
    });
}

renderCart();

document.getElementById("checkoutBtn").addEventListener("click",()=>{
    if(cart.length===0){ alert("Cart is empty!"); return; }

    let customer={
        name: prompt("Enter your name:"),
        email: prompt("Enter your email:"),
        phone: prompt("Enter your phone:"),
        address: prompt("Enter your address:")
    };

    if(!customer.name || !customer.email || !customer.phone || !customer.address){
        alert("All fields are required!");
        return;
    }

    fetch("add_order.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body: JSON.stringify({customer,cart})
    })
    .then(res=>res.json())
    .then(data=>{
        alert(data.message);
        if(data.status==="success"){
            localStorage.removeItem("cart");
            cart=[];
            renderCart();
        }
    });
});
</script>
</body>
</html>
