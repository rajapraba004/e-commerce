<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shop</title>

<style>
*{box-sizing:border-box}
body{font-family:Arial;margin:0;background:#f7f9fc}
header{
  background:#061b30;
  color:white;
  padding:15px 40px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
header h1{font-size:24px;margin:0}
nav a{
  color:white;
  text-decoration:none;
  margin-left:20px;
  font-weight:bold;
}
nav a:hover{color:#f1c40f}

#shopItems{
  display:flex;
  flex-wrap:wrap;
  justify-content:center;
  padding:20px;
}

.card{
  width:220px;
  margin:10px;
  border:1px solid #ddd;
  background:white;
  padding:15px;
  text-align:center;
  border-radius:8px;
}

.card img{
  width:150px;
  height:150px;
  object-fit:cover;
  border-radius:5px;
}

.card h3{margin:10px 0 5px}
.card p{margin:5px 0;font-weight:bold}

button{
  background:#28a745;
  color:white;
  border:none;
  padding:8px 12px;
  cursor:pointer;
  border-radius:5px;
}
button:hover{background:#218838}

.cart-link{
  display:block;
  text-align:center;
  margin:20px;
  font-size:18px;
}
</style>
</head>

<body>

<header>
  <h1>Our Products</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="ecommerce.php">Shop</a>
    <a href="cart.php">Cart</a>
    <a href="add_product.php">Add Product</a>
    <a href="contact.php">For Enquiries</a>
  </nav>
</header>

<div id="shopItems"></div>

<a class="cart-link" href="cart.php">Go to Cart 🛒</a>

<script>
// ADD TO CART
function addToCart(id,name,price,image){
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  let found = cart.find(item => item.id === id);

  if(found){
    found.qty += 1;
  }else{
    cart.push({id,name,price,image,qty:1});
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  alert(name + " added to cart!");
}

// LOAD PRODUCTS
function loadProducts(){
  fetch("get_products.php")
    .then(res => res.json())
    .then(products => {
      let shop = document.getElementById("shopItems");
      shop.innerHTML = "";

      products.forEach(p => {
        let card = document.createElement("div");
        card.className = "card";

        card.innerHTML = `
          <img src="/${p.image}" alt="${p.name}">
          <h3>${p.name}</h3>
          <p>₹${p.price}</p>
          <button>Add to Cart</button>
        `;

        card.querySelector("button").onclick = () => {
          addToCart(p.id, p.name, p.price, p.image);
        };

        shop.appendChild(card);
      });
    })
    .catch(err => console.error("Error loading products:", err));
}

loadProducts();
</script>

</body>
</html>
