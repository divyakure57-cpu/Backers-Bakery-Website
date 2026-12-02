<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Place Your Order - Backers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #edd0f0;
        }

        .order-container {
            width: 100%;
            max-width: 500px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .order-container h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .order-container input,
        .order-container select,
        .order-container textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #6b8359;
        }

        .order-container button {
            width: 100%;
            padding: 12px;
            background: #b42bb7;
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="order-container">
    <h2> Place Your Order</h2>

    <!-- ✅ FIXED PATH -->
    <form action="backend/place_order.php" method="POST">

        <input type="text" name="name" placeholder="Enter your full name" required>

        <input type="tel" name="phone" placeholder="Enter 10 digit phone number" required>

        <select name="cake" required>
            <option value="">Select Flavour</option>
            <option>Chocolate</option>
            <option>Vanilla</option>
            <option>Strawberry</option>
            <option>Butterscotch</option>
            <option>Black Forest</option>
            <option>White Forest</option>
            <option>Red Velvet</option>
            <option>Pineapple</option>
            <option>Mango</option>
            <option>Blueberry</option>
            <option>Rasmalai</option>
            <option>KitKat</option>
            <option>Oreo</option>
            <option>Ferrero Rocher</option>
            <option>Dark Chocolate</option>
            <option>Chocolate Truffle</option>
            <option>Caramel</option>
            <option>Mocha Coffee</option>
            <option>Lemon</option>
            <option>Coconut</option>
            <option>Almond</option>
            <option>Cashew</option>
            <option>Pistachio</option>
            <option>Fruit Cake</option>
            <option>Chocolate Chip</option>
            <option>Marble Cake</option>
            <option>Tiramisu</option>
            <option>Hazelnut</option>
            <option>Buttercream</option>
            <option>Rainbow Cake</option>


        </select>

        <textarea name="address" rows="3" placeholder="Enter full delivery address" required></textarea>
        
        <button type="submit">Place Order</button>
    </form>
</div>

</body>

<script>

window.onload = function(){

    let user = localStorage.getItem("user");

    if(!user){
        alert("Please login first before placing an order.");
        window.location.href = "index.php";
    }

}

</script>

</html>