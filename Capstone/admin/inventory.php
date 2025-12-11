<?php
$inventoryFile = '../admin/Json/InventoryList.json';
$inventory = file_exists($inventoryFile) ? json_decode(file_get_contents($inventoryFile), true) : [];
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
        <h2 class="mb-4">Inventory</h2>
        <div class="mb-3">
          <a href="addItem.php" class="btn btn-primary">Add New Item</a>
          <a href="archive.php" class="btn btn-success">View Archived Items</a>
        </div>
        <br/>
        
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Item Name</th>
                    <th>Item Type</th>
                    <th>Date Added</th>
                    <th>Quantity</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($inventory)): ?>
                    <?php foreach ($inventory as $index => $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['itemName']) ?></td>
                            <td><?= htmlspecialchars($item['itemType']) ?></td>
                            <td><?= htmlspecialchars($item['dateAdded']) ?></td>
                            <td><?= (int)$item['quantity'] ?></td>
                            <td><?= htmlspecialchars($item['description']) ?></td>
                            <td>
                                <form action="editItem.php" method="GET" style="display:inline;">
                                    <input type="hidden" name="index" value="<?= $index ?>">
                                    <button type="submit" class="btn btn-sm btn-warning">Edit</button>
                                </form>
                                <button class="btn btn-sm btn-danger archive-btn" data-index="<?= $index ?>">Archive</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">No inventory items found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<script>
document.querySelectorAll('.archive-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const index = btn.getAttribute('data-index');
        if (confirm("Are you sure you want to archive this item?")) {
            fetch('archive.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ archiveIndex: parseInt(index) })
            })
            .then(res => res.json())
            .then(() => location.reload());
        }
    });
});

document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const index = btn.getAttribute('data-index');
        const row = btn.closest('tr');
        const cells = row.querySelectorAll('td');

        const item = {
            itemName: prompt("Item Name:", cells[0].textContent),
            itemType: prompt("Item Type:", cells[1].textContent),
            dateAdded: cells[2].textContent,
            quantity: prompt("Quantity:", cells[3].textContent),
            description: prompt("Description:", cells[4].textContent)
        };

        fetch('../admin/Json/InventoryList.json')
            .then(res => res.json())
            .then(data => {
                data[index] = item;
                return fetch('editItem.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ updatedInventory: data })
                });
            })
            .then(() => location.reload());
    });
});
</script>
</body>
</html>