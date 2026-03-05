<?php
require 'insert3.php';
require 'update3.php';
require 'delete3.php';
require 'select3.php';
?>

<?php

// CHECK IF EDIT MODE


$editUser = null;



if (isset($_GET['edit'])) {
  $item_id = $_GET['edit'];
  $stmt = $pdo->prepare("SELECT * FROM menuitems WHERE item_id = ?");
  $stmt->execute([$item_id]);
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
<a class="btn btn-light btn-outline-primary w-25" id="menubtn" >Menu Items</a>
<a class="btn btn-light  w-25" id="customerbtn" href="customer.php">Customers</a>
</div>
  </div>

<div class="container-md mt-3 p-5" id="container">
   <div class="row justify-content-center">
    
      <h3 class="mb-2"><?= $editUser ? 'Update User' : 'Add Menu Item' ?></h3>
      <hr>
      <form method="POST">
        <?php if (!empty($editUser)): ?>
          <input type="hidden" name="item_id" value="<?= $editUser['item_id'] ?>">
        <?php endif; ?>
        <div class="d-flex flex-row-md justify-content-center mb-3">
        <label class="m-2">Dish:</label>
        <input class="p-2" type="text" name="dish_name" placeholder="Dish Name" value="<?= !empty($editUser) ? $editUser['dish_name'] : '' ?>" required><br>
        <label class="m-2">Price:</label>
        <input class="p-2" type="text" name="price" placeholder ="Price" value="<?= !empty($editUser) ? $editUser['price'] : '' ?>" required><br>
        <label class="m-2">Category:</label>
        <input class="p-2" type="text" name="category" placeholder="Category(e.g Pasta)" required><br>



  <!-- Submit buttons -->

        <?php if (!empty($editUser)): ?>
          <button class="btn btn-primary" id="update"type="submit" name="update">Update</button>
          <a href="menu.php">Cancel</a>
        <?php else: ?>
          <button class="btn btn-primary" id="button" type="submit" name="add">Add</button>
        <?php endif; ?>
        </form>
      </div>
    </div>

<!-- USER TABLE -->
    
    <h3>Menu List</h3>
    <table border="1" class="table table-striped justify-content-center"  cellpadding="10">

      <tr>
        <th>Dish</th>
        <th>Category</th>
        <th>price</th>
        <th>Action</th>
      </tr>


      <?php foreach ($menuitems as $menuitem): ?>
      <tr>
        
        <td><?= $menuitem['dish_name']?></td>
        <td><?= $menuitem['price'] ?></td>
        <td><?= $menuitem['category'] ?></td>
        <td>
          <a class="btn btn-primary" href="?edit=<?= $menuitem['item_id'] ?>">Edit</a> |
          <a class="btn btn-danger"href="?delete=<?= $menuitem['item_id'] ?>">Delete</a>
        </td>
      </tr>

      <?php endforeach; ?>

    </table>
  </div>
</div>
  </body>
</html>


