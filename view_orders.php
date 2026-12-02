<?php
include "backend/db.php";

$result = $conn->query("SELECT * FROM orders");

echo "<h2>Orders List</h2>";

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<p>";
        echo $row['name']." | ";
        echo $row['phone']." | ";
        echo $row['cake']." | ";
        echo $row['address'];
        echo "</p>";
    }
} else {
    echo "<p>No orders found.</p>";
}
?>