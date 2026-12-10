<?php
require __DIR__ . '/db.php';

if (!$pdo) {
    header('Location: index.php?error=database');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$type = $_POST['type'] ?? '';
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$location = trim($_POST['location'] ?? '');
$itemDate = $_POST['item_date'] ?? '';
$publisher = trim($_POST['publisher'] ?? '');
$contact = trim($_POST['contact'] ?? '');

$dateIsValid = DateTime::createFromFormat('Y-m-d', $itemDate)
    && DateTime::createFromFormat('Y-m-d', $itemDate)->format('Y-m-d') === $itemDate;

if (!in_array($type, ['lost', 'found'], true) || $title === '' || $description === ''
    || $location === '' || !$dateIsValid || $publisher === '' || $contact === '') {
    header('Location: index.php?error=invalid#add-form');
    exit;
}

// الاستعلام المجهز يفصل البيانات عن SQL ويحمي من حقن الاستعلامات.
$statement = $pdo->prepare(
    'INSERT INTO items (type, title, description, location, item_date, contact, publisher)
     VALUES (:type, :title, :description, :location, :item_date, :contact, :publisher)'
);
$statement->execute([
    ':type' => $type,
    ':title' => $title,
    ':description' => $description,
    ':location' => $location,
    ':item_date' => $itemDate,
    ':contact' => $contact,
    ':publisher' => $publisher,
]);

header('Location: index.php?posted=1#listings');
exit;
