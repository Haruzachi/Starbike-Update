<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../config/auth.php"; // Ensure only authorized users can delete

// Make sure we have a valid ID
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header("Location: ../addshop.php?error=Invalid+ID");
    exit();
}

$id = intval($_POST['id']);

// Step 1: Get the image filename from the database
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($image);
$stmt->fetch();
$stmt->close();

// Step 2: If image exists, delete the file
if (!empty($image)) {
    $imagePath = __DIR__ . '/../imgadd/' . $image; // <-- FIXED PATH

    if (file_exists($imagePath) && is_file($imagePath)) {
        unlink($imagePath);
    }
}

// Step 3: Delete the product from the database
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// Step 4: Redirect back to the product list or form
header("Location: ../addshop.php?success=Product+deleted");
exit();