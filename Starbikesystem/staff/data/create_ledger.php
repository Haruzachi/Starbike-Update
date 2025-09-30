<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../config/auth.php"; // <-- Added authentication

$checkout_id = $_GET['checkout_id'] ?? null;
if (!$checkout_id) {
    die("Invalid checkout ID.");
}

$stmt = $conn->prepare("SELECT * FROM checkout WHERE id = ?");
$stmt->bind_param("i", $checkout_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
?>

<h2>Create Ledger for <?= htmlspecialchars($order['full_name']); ?></h2>
<form method="POST" action="process_ledger.php">
    <input type="hidden" name="checkout_id" value="<?= $order['id']; ?>">

    Customer Name: <input type="text" name="customer_name" value="<?= htmlspecialchars($order['full_name']); ?>"><br>
    Address: <textarea name="address"><?= htmlspecialchars($order['address']); ?></textarea><br>
    Contact No: <input type="text" name="contact_no" value="<?= htmlspecialchars($order['number']); ?>"><br>
    Product: <?= htmlspecialchars($order['product_name']); ?><br>
    Price: ₱<?= number_format($order['product_price'], 2); ?><br><br>

    Co-Maker: <input type="text" name="co_maker"><br>
    Invoice No: <input type="text" name="invoice_no"><br>
    OR No: <input type="text" name="or_no"><br>
    Chassis No: <input type="text" name="chassis_no"><br>
    Engine No: <input type="text" name="engine_no"><br>
    Terms: <input type="number" name="terms"><br>
    Monthly Installment: <input type="number" name="monthly_installment" step="0.01"><br>

    <button type="submit">Save Ledger</button>
</form>