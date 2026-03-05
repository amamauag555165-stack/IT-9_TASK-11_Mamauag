<?php

require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';
?>

<?php

// CHECK IF EDIT MODE


$stmt = $pdo->query("SELECT customer_id, first_name, last_name FROM customers");
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $pdo->query("SELECT item_id, dish_name, price FROM menuitems");
$menuitems = $stmt2->fetchAll(PDO::FETCH_ASSOC);

$editUser = null;



if (isset($_GET['edit'])) {
  $order_id = $_GET['edit'];
  $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
  $stmt->execute([$order_id]);
  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>




<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="style.css">
  </head>
  <body>
<!-- ADD / UPDATE FORM -->
 <div class="container-md mt-5 p-2" id="container2">
  <div class="d-flex justify-content-center gap-3 ">
<a class="btn btn-light  btn-outline-primary w-25" id="orderbtn">Orders</a>
<a class="btn btn-light w-25" id="menubtn" href="menu.php" >Menu Items</a>
<a class="btn btn-light  w-25" id="customerbtn" href="customer.php">Customers</a>
</div>
  </div>

<div class="container-md mt-3 p-5" id="container">
   <div class="row justify-content-center">
    
      <h3 class="mb-2"><?= $editUser ? 'Update User' : 'Add New Order' ?></h3>
      <hr>
      <form method="POST">
        <?php if (!empty($editUser)): ?>
          <input type="hidden" name="order_id" value="<?= $editUser['order_id'] ?>">
        <?php endif; ?>
        <div class="d-flex flex-row-md justify-content-center mb-3">

        <label class="m-2">Customer:</label>
        <select name="customer_id" class="form-select w-auto"> 
            <?php foreach ($customers as $customer): ?>
            <option value="<?= $customer['customer_id'] ?>">
            <?= $customer['first_name'] . ' ' . $customer['last_name'] ?>
            </option>
            <?php endforeach; ?>
        </select>

        <label class="m-2">Menu Item:</label>
        <select name="item_id" class="form-select w-auto">
            <?php foreach ($menuitems as $menuitem): ?>
            <option value="<?=$menuitem['item_id']?>">
                <?= $menuitem['dish_name'] ?> (₱<?= $menuitem['price'] ?>
            </option>
            <?php endforeach; ?>
        </select>
        <label class="m-2">Qty:</label>
        <input class="p-2" type="text" name="quantity" placeholder="qty" required><br>



  <!-- Submit buttons -->

        <?php if (!empty($editUser)): ?>
          <button class="btn btn-primary" id="update"type="submit" name="update">Update</button>
          <a href="order.php">Cancel</a>
        <?php else: ?>
          <button class="btn btn-primary" id="button" type="submit" name="add">Add</button>
        <?php endif; ?>
        </form>
      </div>
    </div>

<!-- USER TABLE -->
    
    <h3>Order List</h3>
    <table border="1" class="table table-striped justify-content-center"  cellpadding="10">

      <tr>
        <th>Customer</th>
        <th>Dish</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Date</th>
        <th>Action</th>
      </tr>


      <?php foreach ($orders as $order): ?>

      <tr>
        <td><?= $order['first_name'] . ' ' . $order['last_name'] ?></td>
        <td><?= $order['dish_name'] ?></td>
        <td><?= $order['price'] ?></td>
        <td><?= $order['quantity'] ?></td>
        <td><?= $order['total'] ?></td>
        <td><?= $order['order_date'] ?></td>
        <td>
          <a class="btn btn-primary" href="?edit=<?= $order['order_id'] ?>">Edit</a> |
          <a class="btn btn-danger"href="?delete=<?= $order['order_id'] ?>">Delete</a>
        </td>   
      </tr>

      <?php endforeach; ?>

    </table>
  </div>
</div>
  </body>
</html>


