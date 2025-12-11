<?php
$inventoryFile = '../admin/Json/InventoryList.json';
$archiveFile = '../admin/Json/ArchivedInventory.json';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['restoreIndex'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing restoreIndex']);
    exit;
}

$index = $data['restoreIndex'];

$archived = file_exists($archiveFile) ? json_decode(file_get_contents($archiveFile), true) : [];
$inventory = file_exists($inventoryFile) ? json_decode(file_get_contents($inventoryFile), true) : [];

if (!isset($archived[$index])) {
    http_response_code(404);
    echo json_encode(['error' => 'Archived item not found']);
    exit;
}

// Move the item back
$inventory[] = $archived[$index];
unset($archived[$index]);

// Reindex
$archived = array_values($archived);

// Save changes
file_put_contents($archiveFile, json_encode($archived, JSON_PRETTY_PRINT));
file_put_contents($inventoryFile, json_encode($inventory, JSON_PRETTY_PRINT));

echo json_encode(['success' => true]);
