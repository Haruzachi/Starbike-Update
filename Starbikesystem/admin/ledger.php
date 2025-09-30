<?php
session_start();
require '../config/db.php';
require '../config/auth.php';

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = "";

// Approve/Reject action
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'] === 'approve' ? 'Approved' : 'Rejected';

    // Update ledger
    $stmt = $conn->prepare("UPDATE ledger SET status=? WHERE id=?");
    $stmt->bind_param("si", $action, $id);
    if ($stmt->execute()) {
        // Update checkout linked to ledger
        $stmt2 = $conn->prepare("UPDATE checkout SET status=? WHERE id=(SELECT checkout_id FROM ledger WHERE id=?)");
        $stmt2->bind_param("si", $action, $id);
        $stmt2->execute();
        $stmt2->close();

        $message = "Ledger #$id has been $action successfully!";
    }
    $stmt->close();
}

// Show ledger list
$result = $conn->query("SELECT l.*, c.product_name, c.full_name AS customer 
                        FROM ledger l 
                        JOIN checkout c ON c.id = l.checkout_id 
                        ORDER BY l.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Dashboard - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      display: flex;
    }

    /* Sidebar */
    .sidebar {
      width: 240px;
      background: #ffffff;
      color: black;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      display: flex;
      flex-direction: column;
      padding-top: 20px;
      border-right: 1px solid #e5e7eb;
    }

    .sidebar .logo-container {
      margin-bottom: 20px;
    }

    .menu {
      display: flex;
      flex-direction: column;
      flex: 1;
      overflow-y: auto;
    }

    .menu-link {
      padding: 12px 20px;
      color: #000000;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.2s, color 0.2s;
      border-radius: 6px;
    }

    .menu-link:hover {
      background: #686868;
      color: #ffffff;
    }

    /* Main content with sidebar space */
    main {
      margin-left: 240px;
      padding: 20px;
      flex: 1;
    }

    .orders-container {
      border-radius: 10px;
      border: 1px solid #d1d5db;
      margin-top: 1.5rem;
      background-color: white;
      padding: 1.5rem;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .orders-container h2 {
      font-size: 1.125rem;
      font-weight: bold;
    }

    .table-wrapper {
      overflow-x: auto;
    }

    .orders-table {
      min-width: 100%;
      border-collapse: collapse;
      font-size: 0.875rem;
      border: 1px solid #d1d5db;
    }

    .orders-table thead tr {
      background-color: #f9fafb;
    }

    .orders-table th,
    .orders-table td {
      border: 1px solid #d1d5db;
      padding: 0.5rem 1rem;
      text-align: left;
    }

    .orders-table tr:hover {
      background-color: #f9fafb;
    }

    .no-orders {
      text-align: center;
      padding: 1rem 0;
    }

    .approve-btn {
      background-color: #10b981;
      border: none;
      color: white;
      padding: 8px 16px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    .approve-btn:hover {
      background-color: #059669;
    }

    .reject-btn {
      background-color: #ef4444;
      border: none;
      color: white;
      padding: 8px 16px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    .reject-btn:hover {
      background-color: #dc2626;
    }

    .message {
      background: #d1fae5;
      border: 1px solid #10b981;
      padding: 12px 20px;
      margin-bottom: 15px;
      border-radius: 6px;
      font-weight: 600;
      color: #065f46;
      display: inline-block;
    }

    /* Modal */
    .modal {
      display: none;
    }

    .modal.active {
      display: flex;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
  <div class="logo-container flex items-center justify-center space-x-3 px-4">
    <a href="admin.php" class="flex items-center space-x-3">
      <img src="../img/starbike.png" alt="Starbike Logo" class="w-12 h-12">
      <span class="text-xl font-bold">Admin Dashboard</span>
    </a>
  </div>
  <nav class="menu mt-6 flex-1">
    <a href="dashboard.php" class="menu-link">Dashboard</a>
    <a href="#" class="menu-link">Messages</a>
    <a href="#" class="menu-link">Logs</a>
    <a href="ledger.php" class="menu-link">Ledger</a>
    <a href="products.php" class="menu-link">Products</a>
    <a href="addshop.php" class="menu-link">Add Product</a>
    <a href="#" class="menu-link">Settings</a>
  </nav>
  <div class="p-4">
    <?php if (isset($_SESSION['user'])): ?>
      <a href="../auth/logout.php" class="block text-center bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg">Logout</a>
    <?php else: ?>
      <a href="login.php" class="menu-link">Login</a>
      <a href="register.php" class="menu-link">Register</a>
      <a href="main.php#about" class="menu-link">About</a>
    <?php endif; ?>
  </div>
</aside>

<main class="p-6">
  <h1 class="text-2xl font-bold mb-6 text-center">Ledger Management</h1>

  <!-- Success Message -->
  <?php if (!empty($message)): ?>
    <div class="message">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <div class="orders-container">
    <!-- Header with button -->
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-lg font-semibold">Pending Ledgers</h2>
      <button onclick="openLedgerModal()" 
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
        <i class="fas fa-file-alt mr-2"></i>View All Ledgers
      </button>
    </div>

    <div class="table-wrapper overflow-x-auto">
      <table class="orders-table w-full">
        <thead>
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php if($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-2"><?= $row['id'] ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($row['customer']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($row['product_name']) ?></td>
              <td class="px-4 py-2 text-center">
                <?php if($row['status'] === 'Pending'): ?>
                  <span class="text-yellow-500 font-semibold"><i class="fas fa-hourglass-half"></i> Pending</span>
                <?php elseif($row['status'] === 'Approved'): ?>
                  <span class="text-green-600 font-semibold"><i class="fas fa-check-circle"></i> Approved</span>
                <?php else: ?>
                  <span class="text-red-600 font-semibold"><i class="fas fa-times-circle"></i> Rejected</span>
                <?php endif; ?>
              </td>
              <td class="px-4 py-2 space-x-2">
                <?php if($row['status'] === 'Pending'): ?>
                  <a href="?id=<?= $row['id'] ?>&action=approve" class="approve-btn">Approve</a>
                  <a href="?id=<?= $row['id'] ?>&action=reject" class="reject-btn">Reject</a>
                <?php else: ?>
                  <span class="text-gray-500">No action</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center py-4 text-gray-500">No ledger forms available.</td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<!-- Ledger Modal -->
<div id="ledgerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
  <div class="bg-white rounded-lg shadow-lg w-11/12 max-w-5xl max-h-[90vh] overflow-y-auto relative">
    <button onclick="closeLedgerModal()" class="absolute top-2 right-2 text-gray-600 hover:text-gray-800 text-xl font-bold">
      &times;
    </button>
    <div class="p-6">
      <h3 class="text-xl font-bold mb-4">All Ledgers</h3>
      <div id="modalLedgerContent" class="overflow-x-auto">
        <p class="text-center text-gray-500">Loading...</p>
      </div>
    </div>
  </div>
</div>

<script>
function openLedgerModal() {
  document.getElementById('ledgerModal').classList.remove('hidden');
  document.getElementById('modalLedgerContent').innerHTML = "<p class='text-center text-gray-500'>Loading...</p>";

  fetch('data/fetch_ledger.php')
  .then(response => response.text())
  .then(data => {
    document.getElementById('modalLedgerContent').innerHTML = data;
  })
  .catch(err => {
    document.getElementById('modalLedgerContent').innerHTML = "<p class='text-red-500 text-center'>Failed to load data.</p>";
  });
}

function closeLedgerModal() {
  document.getElementById('ledgerModal').classList.add('hidden');
}
</script>
</body>
</html>