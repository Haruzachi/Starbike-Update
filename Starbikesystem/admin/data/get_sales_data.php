<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../config/auth.php"; // <-- Added authentication

// Get total sales count
$total_sales_query = $conn->query("SELECT COUNT(*) as total_sales FROM checkout");
$total_sales = $total_sales_query->fetch_assoc()['total_sales'];

// Get sales by product
$product_sales = [];
$product_query = $conn->query("SELECT product_name, COUNT(*) as count FROM checkout GROUP BY product_name");
while ($row = $product_query->fetch_assoc()) {
    $product_sales[] = $row;
}

// Get sales per day
$daily_sales = [];
$daily_query = $conn->query("SELECT DATE(order_date) as date, COUNT(*) as count FROM checkout GROUP BY DATE(order_date) ORDER BY date ASC");
while ($row = $daily_query->fetch_assoc()) {
    $daily_sales[] = $row;
}

// Return JSON
echo json_encode([
    'total_sales' => $total_sales,
    'product_sales' => $product_sales,
    'daily_sales' => $daily_sales
]);