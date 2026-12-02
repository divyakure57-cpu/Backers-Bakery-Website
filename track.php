<?php
include "backend/db.php";

$status = "";

if(isset($_POST['order_id'])){
    $order_id = $_POST['order_id'];

    $result = $conn->query("SELECT status FROM orders WHERE id = $order_id");

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $status = $row['status'];
    } else {
        $status = "Order not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Track Order</title>
</head>
<body>

<h2>Track Your Order</h2>

<form method="POST">
    <input type="number" name="order_id" placeholder="Enter Order ID" required>
    <button type="submit">Track</button>
</form>

<?php if($status != ""): ?>
    <h3>Status: <?php echo $status; ?></h3>
<?php endif; ?>

</body>
</html>