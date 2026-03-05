<?php

require 'config.php';

$stmt = $pdo->query("
    SELECT orders.order_id, customers.first_name, customers.last_name, menuitems.dish_name, menuitems.price, orders.quantity,
    (menuitems.price * orders.quantity) AS total, orders.order_date FROM orders INNER JOIN customers ON orders.customer_id = customers.customer_id
    INNER JOIN menuitems ON orders.item_id = menuitems.item_id ORDER BY orders.order_date DESC
");

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

