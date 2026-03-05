<?php
require 'insert2.php';
require 'update2.php';
require 'delete2.php';
require 'select2.php';
?>

<?php

// CHECK IF EDIT MODE


$editUser = null;



if (isset($_GET['edit'])) {
  $customer_id = $_GET['edit'];
  $stmt = $pdo->prepare("SELECT * FROM customers WHERE customer_id = ?");
  $stmt->execute([$customer_id]);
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
<a class="btn btn-light w-25" id="orderbtn" href="order.php">Orders</a>
<a class="btn btn-light w-25" id="menubtn" href="menu.php">Menu Items</a>
<a class="btn btn-light btn-outline-primary w-25" id="customerbtn">Customers</a>
</div>
  </div>

<div class="container-md mt-3 p-5" id="container">
  
   <div class="row justify-content-center">
    
      <h3 class="mb-2"><?= $editUser ? 'Update User' : 'Add New Customer' ?></h3>
      <hr>
      <form method="POST">
        <?php if (!empty($editUser)): ?>
          <input type="hidden" name="customer_id" value="<?= $editUser['customer_id'] ?>">
        <?php endif; ?>
        <div class="d-flex flex-row-md justify-content-center mb-3">
        <label class="m-2">First Name:</label>
        <input class="p-2" type="text" name="first_name" placeholder="First Name" value="<?= !empty($editUser) ? $editUser['first_name'] : '' ?>" required><br>
        <label class="m-2">Last Name:</label>
        <input class="p-2" type="text" name="last_name" placeholder ="Last Name" value="<?= !empty($editUser) ? $editUser['last_name'] : '' ?>" required><br>
        <label class="m-2">Phone Number:</label>
        <input class="p-2" type="text" name="phone_number" placeholder="Phone Number" required><br>



  <!-- Submit buttons -->

        <?php if (!empty($editUser)): ?>
          <button class="btn btn-primary" id="update"type="submit" name="update">Update</button>
          <a href="customer.php">Cancel</a>
        <?php else: ?>
          <button class="btn btn-primary" id="button" type="submit" name="add">Add</button>
        <?php endif; ?>
        </form>
      </div>
    </div>

<!-- USER TABLE -->
    
    <h3>Customer List</h3>
    <table border="1" class="table table-striped" id="table" cellpadding="10">

      <tr>
        <th>Name</th>
        <th>Phone Number</th>
        <th>Action></th>
      </tr>


      <?php foreach ($customers as $customer): ?>
      <tr>
        
        <td><?= $customer['first_name'] . ' ' . $customer['last_name'] ?></td>
        <td><?= $customer['phone_number'] ?></td>
        <td>
          <a class="btn btn-primary"href="?edit=<?= $customer['customer_id'] ?>">Edit</a> |
          <a class="btn btn-danger"href="?delete=<?= $customer['customer_id'] ?>">Delete</a>
        </td>
      </tr>

      <?php endforeach; ?>  

    </table>
  </div>
</div>
  </body>
</html>


