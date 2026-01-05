<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MyStore</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

body{
  font-family:Segoe UI, Arial, sans-serif;
  background:linear-gradient(135deg,#f5f7fa,#c3cfe2);
  color:#333;
}

/* HEADER */
header{
  background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
  color:white;
  padding:15px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  position:relative;
}

header h1{
  font-size:22px;
  font-weight:600;
}

/* HAMBURGER */
.menu-toggle{
  font-size:30px;
  cursor:pointer;
  display:none;
  transition:transform 0.3s ease;
}

.menu-toggle.rotate{
  transform:rotate(90deg);
}

/* NAV */
nav{
  display:flex;
  gap:20px;
}

nav a{
  color:white;
  text-decoration:none;
  font-weight:500;
}

nav a:hover{
  color:#ffd369;
}

/* HERO */
.hero{
  min-height:75vh;
  display:flex;
  justify-content:center;
  align-items:center;
  text-align:center;
  padding:30px;
  background:linear-gradient(135deg,#667eea,#764ba2);
  color:white;
}

.hero-box{
  background:rgba(255,255,255,0.15);
  padding:30px;
  border-radius:15px;
  backdrop-filter:blur(8px);
}

.hero h2{
  font-size:34px;
  margin-bottom:15px;
}

.hero p{
  font-size:18px;
  margin-bottom:20px;
}

.hero button{
  padding:12px 22px;
  background:#ffd369;
  color:#333;
  border:none;
  border-radius:25px;
  font-size:16px;
  cursor:pointer;
}

.hero button:hover{
  background:#ffb703;
}

/* FEATURES */
.features{
  display:flex;
  flex-wrap:wrap;
  justify-content:center;
  gap:25px;
  padding:60px 20px;
}

.feature{
  background:white;
  width:280px;
  padding:25px;
  border-radius:18px;
  text-align:center;
  box-shadow:0 10px 25px rgba(0,0,0,0.12);
  transition:transform 0.3s;
}

.feature:hover{
  transform:translateY(-8px);
}

.feature h3{
  margin-bottom:10px;
  color:#764ba2;
}

/* FOOTER */
footer{
  background:#1f2933;
  color:#ccc;
  text-align:center;
  padding:18px;
  font-size:14px;
}

/* MOBILE MENU */
@media(max-width:768px){

  .menu-toggle{
    display:block;
  }

  nav{
    position:absolute;
    top:100%;
    left:0;
    width:100%;
    background:#203a43;
    flex-direction:column;
    overflow:hidden;
    max-height:0;
    transition:max-height 0.4s ease;
  }

  nav a{
    padding:15px 20px;
    border-top:1px solid rgba(255,255,255,0.15);
  }

  nav.show{
    max-height:400px;
  }
}
</style>
</head>

<body>

<header>
  <h1>MyStore</h1>

  <div class="menu-toggle" id="menuIcon" onclick="toggleMenu()">☰</div>

  <nav id="navMenu">
    <a href="index.php" onclick="closeMenu()">Home</a>
    <a href="ecommerce.php" onclick="closeMenu()">Shop</a>
    <a href="cart.php" onclick="closeMenu()">Cart</a>
    <a href="add_product.php" onclick="closeMenu()">Add Product</a>
    <a href="contact.php" onclick="closeMenu()">Contact</a>
  </nav>
</header>

<section class="hero">
  <div class="hero-box">
    <h2>Smart Shopping Starts Here</h2>
    <p>Modern • Secure • Fast • Reliable</p>
    <button><a href="ecommerce.php">Explore Store</a></button>
  </div>
</section>

<section class="features">
  <div class="feature">
    <h3>Fast Delivery</h3>
    <p>Lightning fast shipping across India.</p>
  </div>
  <div class="feature">
    <h3>Secure Payments</h3>
    <p>100% protected transactions.</p>
  </div>
  <div class="feature">
    <h3>Customer Support</h3>
    <p>24/7 assistance anytime.</p>
  </div>
</section>

<footer>
  <p>© 2025 MyStore. All rights reserved.</p>
</footer>

<script>
function toggleMenu(){
  const nav = document.getElementById("navMenu");
  const icon = document.getElementById("menuIcon");

  nav.classList.toggle("show");

  if(icon.innerHTML === "☰"){
    icon.innerHTML = "✖";
    icon.classList.add("rotate");
  }else{
    icon.innerHTML = "☰";
    icon.classList.remove("rotate");
  }
}

function closeMenu(){
  const nav = document.getElementById("navMenu");
  const icon = document.getElementById("menuIcon");

  nav.classList.remove("show");
  icon.innerHTML = "☰";
  icon.classList.remove("rotate");
}
</script>

</body>
</html>
