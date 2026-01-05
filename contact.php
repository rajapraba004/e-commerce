
<?php
include "db.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = $conn->real_escape_string($_POST["name"]);
    $email   = $conn->real_escape_string($_POST["email"]);
    $phone   = $conn->real_escape_string($_POST["phone"]);
    $address = $conn->real_escape_string($_POST["message"]);

    $sql = "INSERT INTO orders (customer_name, customer_email, phone, address) 
            VALUES ('$name','$email','$phone','$address')";
    if ($conn->query($sql)) {
        $msg = "✅ Your message has been sent successfully!";
    } else {
        $msg = "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
    header {
      background: #061b30;
      color: white;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      font-size: 24px;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
    }
    .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 10px;
                 box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; }
    input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 6px; }
    button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 6px; cursor: pointer; }
    button:hover { background: #218838; }
    .msg { text-align: center; margin-bottom: 15px; font-weight: bold; }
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

      <a href="contact.php">Contact</a>
    </nav>
  </header>
  <div class="container">
    <h2>📞 Contact Us</h2>
    <div class="msg"><?= $msg ?></div>
    <form method="POST">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <input type="text" name="phone" placeholder="Phone Number" required>
      <textarea name="message" rows="5" placeholder="Your enquiry" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>
</body>
</html>
