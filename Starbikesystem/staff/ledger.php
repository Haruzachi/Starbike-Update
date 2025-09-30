<?php
session_start();
require '../config/db.php';
require '../config/auth.php';

if ($_SESSION['user']['role'] !== 'staff') {
    header("Location: ../login.php");
    exit;
}

$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkout_id = intval($_POST['checkout_id']);
    $staff_id = $_SESSION['user']['id'];
    $customer_name = $_POST['customer_name'];
    $address = $_POST['address'];
    $contact_no = $_POST['contact_no'];
    $co_maker = $_POST['co_maker'];
    $invoice_no = $_POST['invoice_no'];
    $invoice_date = $_POST['invoice_date'];
    $or_no = $_POST['or_no'];
    $or_date = $_POST['or_date'];
    $chassis_no = $_POST['chassis_no'];
    $engine_no = $_POST['engine_no'];
    $color = $_POST['color'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $dp = $_POST['dp'];
    $pn_value = $_POST['pn_value'];
    $tcp = $_POST['tcp'];
    $terms = $_POST['terms'];
    $monthly_installment = $_POST['monthly_installment'];
    $remarks = $_POST['remarks'];

    $stmt = $conn->prepare("INSERT INTO ledger 
        (checkout_id, staff_id, customer_name, address, contact_no, co_maker, invoice_no, invoice_date, or_no, or_date, chassis_no, engine_no, color, model, year, dp, pn_value, tcp, terms, monthly_installment, remarks)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "iisssssssssssssdddids",
        $checkout_id, $staff_id, $customer_name, $address, $contact_no, $co_maker, $invoice_no, $invoice_date, $or_no, $or_date, $chassis_no, $engine_no, $color, $model, $year, $dp, $pn_value, $tcp, $terms, $monthly_installment, $remarks
    );
    if($stmt->execute()) {
        $success = "✅ Ledger created successfully! Status: Pending.";
    }
    $stmt->close();
}

// Show pending checkouts for staff to select
$result = $conn->query("SELECT * FROM checkout WHERE status='Pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Starbike Dashboard - Staff</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="../img/starbike.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<style>
body { margin:0; padding:0; font-family: Arial, sans-serif; background:#f3f4f6; display:flex; }
.sidebar { width:240px; background:#fff; color:black; height:100vh; position:fixed; top:0; left:0; display:flex; flex-direction:column; padding-top:20px; border-right:1px solid #e5e7eb; }
.sidebar .logo-container { margin-bottom:20px; }
.menu { display:flex; flex-direction:column; flex:1; overflow-y:auto; }
.menu-link { padding:12px 20px; color:#000; text-decoration:none; font-weight:600; transition:background 0.2s,color 0.2s; border-radius:6px; }
.menu-link:hover { background:#686868; color:#fff; }
main { margin-left:240px; padding:20px; flex:1; }
</style>
</head>
<body>

<aside class="sidebar">
  <div class="logo-container flex items-center justify-center space-x-3 px-4">
    <a href="staff.php" class="flex items-center space-x-3">
      <img src="../img/starbike.png" alt="Starbike Logo" class="w-12 h-12">
      <span class="text-xl font-bold text-black">Staff Dashboard</span>
    </a>
  </div>

  <nav class="menu mt-6 flex-1">
    <a href="dashboard.php" class="menu-link">Dashboard</a>
    <a href="#" class="menu-link">Messages</a>
    <a href="logs.php" class="menu-link">Logs</a>
    <a href="ledger.php" class="menu-link">Ledger</a>
    <a href="#" class="menu-link">Reports</a>
    <a href="#" class="menu-link">Settings</a>
  </nav>

  <div class="p-4">
    <a href="../auth/logout.php" class="w-full block text-center bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition">
      Logout
    </a>
  </div>
</aside>

<main>
  <h1 class="text-2xl font-bold mb-6">Create Ledger Form</h1>

  <!-- Success message -->
  <?php if($success): ?>
    <div id="success-message" class="mb-4 p-4 bg-green-100 text-green-800 rounded shadow">
      <?= $success ?>
    </div>
    <script>
      setTimeout(() => { document.getElementById('success-message').style.display = 'none'; }, 3000);
    </script>
  <?php endif; ?>

  <form method="POST" class="bg-white p-6 rounded-lg shadow-lg space-y-4 max-w-4xl mx-auto">

    <!-- Checkout Selection -->
    <div>
      <label class="block text-sm font-semibold mb-1">Select Checkout</label>
      <select name="checkout_id" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
        <?php while($row = $result->fetch_assoc()): ?>
          <option value="<?= $row['id'] ?>"><?= $row['full_name'] ?> - <?= $row['product_name'] ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <!-- Customer Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-semibold mb-1">Customer Name</label>
        <input type="text" name="customer_name" placeholder="Customer Name" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Address</label>
        <input type="text" name="address" placeholder="Address" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Contact Number</label>
        <input type="text" name="contact_no" placeholder="Contact Number" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Co-maker</label>
        <input type="text" name="co_maker" placeholder="Co-maker" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
    </div>

    <!-- Invoice & OR Info -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <label class="block text-sm font-semibold mb-1">Invoice No</label>
        <input type="text" name="invoice_no" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Invoice Date</label>
        <input type="date" name="invoice_date" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">OR No</label>
        <input type="text" name="or_no" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">OR Date</label>
        <input type="date" name="or_date" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
    </div>

    <!-- Vehicle Info -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <label class="block text-sm font-semibold mb-1">Chassis No</label>
        <input type="text" name="chassis_no" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Engine No</label>
        <input type="text" name="engine_no" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Color</label>
        <input type="text" name="color" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Model</label>
        <input type="text" name="model" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
    </div>

    <!-- Year & Payment Info -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <label class="block text-sm font-semibold mb-1">Year</label>
        <input type="text" name="year" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">DP</label>
        <input type="number" name="dp" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">PN Value</label>
        <input type="number" name="pn_value" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">TCP</label>
        <input type="number" name="tcp" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
    </div>

    <!-- Terms & Monthly Installment -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-semibold mb-1">Terms</label>
        <input type="number" name="terms" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Monthly Installment</label>
        <input type="number" name="monthly_installment" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
      </div>
    </div>

    <!-- Remarks -->
    <div>
      <label class="block text-sm font-semibold mb-1">Remarks</label>
      <textarea name="remarks" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
    </div>

    <!-- Submit Button -->
    <div class="text-right">
      <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-6 rounded transition">
        Save Ledger
      </button>
    </div>

  </form>
</main>

</body>
</html>
