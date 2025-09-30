<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../config/auth.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $product_id     = intval($_POST['product_id']);
    $full_name      = trim($_POST['full_name']);
    $number         = trim($_POST['number']);
    $address        = trim($_POST['address']);
    $payment_method = trim($_POST['payment_method']);

    // Fetch product details
    $stmt = $conn->prepare("SELECT name, price, image FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->bind_result($product_name, $product_price, $product_image);
    $stmt->fetch();
    $stmt->close();

    if (!$product_name) {
        die("Product not found.");
    }

    // Insert into checkout table with status 'Pending'
    $stmt = $conn->prepare("
        INSERT INTO checkout (product_id, product_name, product_price, product_image, full_name, number, address, payment_method, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
    ");
    $stmt->bind_param("isdsssss", $product_id, $product_name, $product_price, $product_image, $full_name, $number, $address, $payment_method);

    if ($stmt->execute()) {
        header("Location: ../12.orders.php?success=1");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>