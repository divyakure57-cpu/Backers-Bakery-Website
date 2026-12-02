<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Backers - Sweet Moments</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if(isset($_GET['success'])): ?>
    <div id="msg" style="background:#d4edda;color:#155724;padding:12px;margin:10px;border-radius:6px;">
        🎉 Order placed successfully!
    </div>
<?php endif; ?>

<!-- NAVBAR -->
<header>
    <div class="logo">
        <img src="images/logo.jpg" alt="Backers Logo">
        <span>Backers</span>
    </div>

    <nav>
        <ul id="menu">
            <li><a href="#">Home</a></li>
            <li><a href="#products">Cakes</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#" onclick="showLogin()">Login</a></li>
            <li><a href="track.php">Track Order</a></li>
        </ul>
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Freshly Baked Happiness</h1>
        <p>Making your celebrations sweeter every day</p>
       
        <a href="order.php" class="btn">Order Now</a>
    </div>
</section>

<!-- product section -->


</section>

<section id="products" class="products">

<h2>Our Products</h2>

<h3>Cakes</h3>
<div class="product-container" id="cakes-list"></div>

<h3>Cupcakes</h3>
<div class="product-container" id="cupcake-list"></div>

<h3>Pastries</h3>
<div class="product-container" id="pastry-list"></div>

<h3>Brownies</h3>
<div class="product-container" id="brownie-list"></div>

<h3>Donuts</h3>
<div class="product-container" id="donut-list"></div>

<h3>Chocolates</h3>
<div class="product-container" id="chocolates-list"></div>

<h3>Cookis</h3>
<div class="product-container" id="cookies-list"></div>
</section>


<!-- ABOUT -->
<section class="about">

<h2>About Backers</h2>

<p>
Backers is a premium online bakery delivering freshly baked cakes made with love.
We ensure high-quality ingredients and on-time delivery for all your special moments.
</p>

<div class="about-info">

<div class="info-box">
<h3>📍 Location</h3>
<p>Vasmat Road<br>Parbhani, India</p>
</div>

<div class="info-box">
<h3>📞 Phone</h3>
<p>+91 87673 04936<br>+91 88301 02203</p>
</div>

<div class="info-box">
<h3>📧 Email</h3>
<p>@backersbakery.com</p>
</div>

<div class="info-box">
<h3>⏰ Opening Hours</h3>
<p>Mon – Sun<br>9:00 AM – 10:00 PM</p>
</div>

<div class="info-box">
<h3>📷 Instagram</h3>
<p>@backers_bakery</p>
</div>

<div class="info-box">
<h3>🚚 Delivery</h3>
<p>Fast delivery across Parbhani</p>
</div>

</div>

</section>

<!-- FOOTER -->
<footer>
    <p>© 2026 Backers | Designed with ❤️</p>
</footer>

<!-- LOGIN MODAL -->
<div class="modal" id="loginModal">
    <div class="modal-content">

        <h3>User Login</h3>

        <input type="email" id="email" placeholder="Enter Email">

        <input type="password" id="password" placeholder="Enter Password">

        <button onclick="login()">Login</button>

        <button onclick="closeLogin()">Close</button>

        <!-- LOGIN MESSAGE -->
        <p id="loginMessage" style="color:green; display:none; margin-top:10px;">
            ✅ Login Successful!
        </p>

    </div>
</div>

<script src="script.js"></script>

<!-- AUTO DISAPPEAR MESSAGE -->
</script>
<script>
window.onload = function() {
    const msg = document.getElementById("msg");
    if(msg){
        setTimeout(function(){
            msg.style.transition = "opacity 0.5s ease";
            msg.style.opacity = "0";
            setTimeout(() => msg.remove(), 500);
        }, 3000);
    }
};
</script>
</body>
</html> 

<script src="script.js"></script>
