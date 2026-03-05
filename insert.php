<?php

require 'config.php';

if(isset($_POST['add'])){

    $customer_id = $_POST['customer_id'];
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];

    $stmt = $pdo->prepare("
        INSERT INTO orders (customer_id, item_id, quantity, order_date)
        VALUES (?, ?, ?, NOW())
    ");

    $stmt->execute([$customer_id, $item_id, $quantity]);

    echo "Order added successfully!";
}
?>