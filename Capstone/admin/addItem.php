<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = 'Json/InventoryList.json';

    $newItem = [
        "itemName" => $_POST['itemName'],
        "itemType" => $_POST['itemType'],
        "dateAdded" => date('Y-m-d'),
        "quantity" => (int)$_POST['quantity'],
        "description" => $_POST['description']
    ];

    $inventory = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $inventory[] = $newItem;

    file_put_contents($file, json_encode($inventory, JSON_PRETTY_PRINT));

    header("Location: inventory.php");
    exit;
}
?>
<!DOCTYPE html>
<?php
require_once 'validate.php';
require 'name.php';
?>
<html lang="en">
<head>
  <title>Renato's Place Private Resort and Events</title>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" type="text/css" href="../admin/css/bootstrap.css" />
  <link rel="stylesheet" type="text/css" href="../admin/css/style.css" />
  <link rel="stylesheet" type="text/css" href="../admin/css/inventorymodule.css" />
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>
<nav class="navbar navbar-default" style="background-color:rgba(0, 0, 0, 0.1);">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand">Renato's Place Private Resort and Events</a>
    </div>
    <ul class="nav navbar-nav pull-right">
      <li class="dropdown">
        <a class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
          <i class="glyphicon glyphicon-user"></i> <?php echo $name; ?>
        </a>
        <ul class="dropdown-menu">
          <li><a href="logout.php"><i class="glyphicon glyphicon-off"></i> Logout</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>

<div class="container-fluid">
  <ul class="nav nav-pills">
    <li><a href="home.php">Home</a></li>
    <li><a href="reserve.php">Reservation</a></li>
    <li class="active"><a href="inventory.php">Inventory</a></li>
    <li><a href="settings.php">Settings</a></li>
  </ul>
</div>
<br/>
<body class="p-4">
<div class="container">
    <h2>Add New Item</h2>
    <form method="POST">
        <div class="form-group">
            <label>Item Name</label>
            <input name="itemName" required class="form-control">
        </div>
        <div class="form-group">
            <label>Item Type</label>
            <input name="itemType" required class="form-control">
        </div>
        <div class="form-group">
            <label>Date Added</label>
            <input type="date" name="dateAdded" required class="form-control" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="form-group">
            <label>Quantity</label>
            <input name="quantity" type="number" min="1" required class="form-control">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <button class="btn btn-success" type="submit">Add Item</button>
        <a href="inventory.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
