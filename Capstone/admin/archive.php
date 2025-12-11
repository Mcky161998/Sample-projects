<?php
$inventoryFile = '../admin/Json/InventoryList.json';
$archiveFile = '../admin/Json/ArchivedInventory.json';

// Archive logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (isset($input['archiveIndex'])) {
        $inventory = file_exists($inventoryFile) ? json_decode(file_get_contents($inventoryFile), true) : [];
        $archived = file_exists($archiveFile) ? json_decode(file_get_contents($archiveFile), true) : [];

        $index = $input['archiveIndex'];

        if (isset($inventory[$index])) {
            $archived[] = $inventory[$index];
            array_splice($inventory, $index, 1);

            file_put_contents($inventoryFile, json_encode($inventory, JSON_PRETTY_PRINT));
            file_put_contents($archiveFile, json_encode($archived, JSON_PRETTY_PRINT));

            echo json_encode(['success' => true]);
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'Invalid index']);
        exit;
    }

    if (isset($input['restoreIndex'])) {
        $inventory = file_exists($inventoryFile) ? json_decode(file_get_contents($inventoryFile), true) : [];
        $archived = file_exists($archiveFile) ? json_decode(file_get_contents($archiveFile), true) : [];

        $index = $input['restoreIndex'];

        if (isset($archived[$index])) {
            $inventory[] = $archived[$index];
            array_splice($archived, $index, 1);

            file_put_contents($inventoryFile, json_encode($inventory, JSON_PRETTY_PRINT));
            file_put_contents($archiveFile, json_encode($archived, JSON_PRETTY_PRINT));

            echo json_encode(['success' => true]);
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'Invalid index']);
        exit;
    }
}

$archived = file_exists($archiveFile) ? json_decode(file_get_contents($archiveFile), true) : [];
?>
<!DOCTYPE html>
<?php require_once 'validate.php'; 
 require 'name.php'; ?>
<html lang="en">
<head>
  <title>Renato's Place Private Resort and Events</title>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" type="text/css" href="../admin/css/bootstrap.css" />
  <link rel="stylesheet" type="text/css" href="../admin/css/style.css" />
  <link rel="stylesheet" type="text/css" href="../admin/css/inventorymodule.css" />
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
<div class="container">
  <h2>Archived Inventory Items</h2>
  <a href="inventory.php" class="btn btn-primary mb-3">Back to Inventory</a>
  <br/>
  <br/>
  <table class="table table-bordered">
    <thead class="thead-dark">
      <tr>
        <th>Item Name</th>
        <th>Item Type</th>
        <th>Date Added</th>
        <th>Quantity</th>
        <th>Description</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($archived)): ?>
        <?php foreach ($archived as $index => $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['itemName']) ?></td>
            <td><?= htmlspecialchars($item['itemType']) ?></td>
            <td><?= htmlspecialchars($item['dateAdded']) ?></td>
            <td><?= (int)$item['quantity'] ?></td>
            <td><?= htmlspecialchars($item['description']) ?></td>
            <td>
              <button class="btn btn-sm btn-success restore-btn" data-index="<?= $index ?>">Restore</button>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center">No archived items found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<script>
document.querySelectorAll('.restore-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const index = btn.getAttribute('data-index');
    if (confirm("Restore this item to inventory?")) {
      fetch('archive.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ restoreIndex: parseInt(index) })
      })
      .then(res => res.json())
      .then(() => location.reload());
    }
  });
});
</script>
</body>
</html>
