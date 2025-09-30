<?php
// Include database and authentication
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../config/auth.php"; // <-- Added authentication

// Ensure this is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate required fields
    if (empty($_POST['category']) || empty($_POST['name']) || empty($_POST['price']) || !isset($_FILES['image'])) {
        die("Error: Missing required fields.");
    }

    $category = trim($_POST['category']);
    $name     = trim($_POST['name']);
    $price    = str_replace(',', '', $_POST['price']);

    // Validate price
    if (!is_numeric($price)) {
        die("Error: Invalid price format.");
    }

    // Handle image upload
    $imageName = basename($_FILES['image']['name']);
    $imageTmp  = $_FILES['image']['tmp_name'];

    // Validate image type
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $fileExtension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
    if (!in_array($fileExtension, $allowedExtensions)) {
        die("Error: Only JPG, JPEG, PNG, and GIF files are allowed.");
    }

    // Save images to /admin/imgadd/
    $uploadDir  = __DIR__ . '/../imgadd/'; // one folder up from /data/
    $uploadPath = $uploadDir . $imageName;

    // Make sure the folder exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Store only the file name in the database
    $sql = "INSERT INTO products (category, name, price, image) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("ssds", $category, $name, $price, $imageName);

    if ($stmt->execute()) {
        // Move the uploaded image to the folder
        if (move_uploaded_file($imageTmp, $uploadPath)) {
            header("Location: ../addshop.php?success=1");
            exit();
        } else {
            echo "Error: Failed to upload image.";
        }
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request method.";
}
?>