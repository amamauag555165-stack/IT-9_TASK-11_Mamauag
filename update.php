<?php
require 'config.php';

if(isset($_POST['update'])){

    $order_id = $_POST['order_id'];
    $quantity = $_POST['quantity'];
    
    $stmt = $pdo->prepare("UPDATE orders SET quantity = ? WHERE order_id = ?");
    $stmt->execute([$quantity, $order_id]);

    echo "Order updated successfully!";
}
?>