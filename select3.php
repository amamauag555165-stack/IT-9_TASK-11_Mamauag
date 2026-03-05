<?php

require 'config.php';

$stmt = $pdo->query("SELECT * FROM menuitems");
$menuitems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
