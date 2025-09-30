<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../config/auth.php"; // Authentication check

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure the user is logged in
    if (!isset($_SESSION['user']['id'])) {
        die("Unauthorized access.");
    }

    $staff_id = intval($_SESSION['user']['id']); // Staff ID from session

    // Prepare SQL statement
    $stmt = $conn->prepare("
        INSERT INTO ledger (
            checkout_id, 
            staff_id, 
            customer_name, 
            address, 
            contact_no, 
            co_maker, 
            invoice_no, 
            or_no, 
            chassis_no, 
            engine_no, 
            terms, 
            monthly_installment, 
            status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
    ");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    // Types:
    // i - integer, s - string
    // checkout_id (i), staff_id (i), customer_name (s), address (s), contact_no (s),
    // co_maker (s), invoice_no (s), or_no (s), chassis_no (s), engine_no (s), terms (s), monthly_installment (s)
    $stmt->bind_param(
        "iissssssssss",
        $_POST['checkout_id'],
        $staff_id,
        $_POST['customer_name'],
        $_POST['address'],
        $_POST['contact_no'],
        $_POST['co_maker'],
        $_POST['invoice_no'],
        $_POST['or_no'],
        $_POST['chassis_no'],
        $_POST['engine_no'],
        $_POST['terms'],
        $_POST['monthly_installment']
    );

    // Execute and redirect on success
    if ($stmt->execute()) {
        header("Location: ../dashboard.php?ledger_saved=1");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>