<?php
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";

// === FETCH TOP CARDS ===
// Total Orders
$result = $conn->query("SELECT COUNT(*) AS total_orders FROM checkout");
$totalOrders = $result->fetch_assoc()['total_orders'];

// Total Revenue
$result = $conn->query("SELECT SUM(product_price) AS total_revenue FROM checkout");
$totalRevenue = $result->fetch_assoc()['total_revenue'] ?? 0;

// New Users
$result = $conn->query("SELECT COUNT(*) AS total_users FROM users");
$totalUsers = $result->fetch_assoc()['total_users'];

// Product Count
$result = $conn->query("SELECT COUNT(*) AS total_products FROM products");
$totalProducts = $result->fetch_assoc()['total_products'];

// === FETCH PIE CHART DATA ===
$pieData = [];
$pieLabels = [];
$result = $conn->query("SELECT product_name, COUNT(*) AS order_count FROM checkout GROUP BY product_name");
while ($row = $result->fetch_assoc()) {
    $pieLabels[] = $row['product_name'];
    $pieData[] = $row['order_count'];
}
$orderQuery = $conn->query("SELECT full_name, number, address, payment_method FROM checkout ORDER BY order_date DESC");

// === FETCH LINE CHART DATA ===
$lineLabels = [];
$lineData = [];
$result = $conn->query("
    SELECT DATE(order_date) AS order_day, SUM(product_price) AS revenue
    FROM checkout
    GROUP BY DATE(order_date)
    ORDER BY order_day
");
while ($row = $result->fetch_assoc()) {
    $lineLabels[] = $row['order_day'];
    $lineData[] = $row['revenue'];
}

// === REGISTRATION APPROVAL & DECLINE LOGIC ===
$approvalMessages = [];

// Approve user
if (isset($_POST['approve_id'])) {
    $id = (int)$_POST['approve_id'];

    $stmt = $conn->prepare("SELECT username, email FROM registrations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $regUser = $result->fetch_assoc();
    $stmt->close();

    if ($regUser) {
        $username = $regUser['username'];
        $email = $regUser['email'];
        $tempPassword = bin2hex(random_bytes(4));
        $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, password, temp_password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $hashedPassword, $tempPassword);
        if ($stmt->execute()) {
            $approvalMessages[] = "User <b>$username</b> approved. Temporary password: <b>$tempPassword</b>";
            $stmtDel = $conn->prepare("DELETE FROM registrations WHERE id = ?");
            $stmtDel->bind_param("i", $id);
            $stmtDel->execute();
            $stmtDel->close();
        } else {
            $approvalMessages[] = "Error approving user: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Decline user
if (isset($_POST['decline_id'])) {
    $id = (int)$_POST['decline_id'];
    $stmt = $conn->prepare("DELETE FROM registrations WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $approvalMessages[] = "Registration declined and deleted.";
    } else {
        $approvalMessages[] = "Error declining user: " . $stmt->error;
    }
    $stmt->close();
}

$pendingRegs = $conn->query("SELECT * FROM registrations ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Dashboard - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #ffffffff;
      display: flex;
    }

    /* Sidebar */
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
  flex: 1; /* take up remaining space */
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

.dashboard {
        padding: 20px;
        max-width: 1200px;
        margin: auto;
    }
    h1 {
        text-align: center;
        margin-bottom: 30px;
    }
    .cards {
        display: flex;
        gap: 20px;
        justify-content: space-around;
        margin-bottom: 30px;
    }
    .card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        flex: 1;
        text-align: center;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .card h2 {
        font-size: 2em;
        margin: 10px 0;
    }
    .charts {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    .chart-container {
        background: white;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        flex: 1;
        min-width: 400px;
    }
  
    .stat-card {
    border-radius: 10px;
    background: white;
    padding: 1.5rem;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid;
  }
  .stat-card h3 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
  }
  .stat-card p {
    font-size: 1.5rem;
    color: #111827;
  }

 .chart-box {
    border-radius: 10px;
    border: 1px solid;
    background: white;
    padding: 1.5rem;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: box-shadow 0.3s ease;
  }
  .chart-box h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 1rem;
  }
  .chart-box:hover {
    box-shadow: 0 12px 25px rgba(0,0,0,0.1);
  }
  .orders-container {
    border-radius: 10px;
    border: 1px solid;
    margin-top: 1.5rem;
    background-color: white;
    padding: 1.5rem;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.orders-container h2 {
    font-size: 1.125rem;
    font-weight: bold;
    margin-bottom: 1rem;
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

  button.approve-btn {
    background-color: #10b981;
    border: none;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s ease;
  }
  button.approve-btn:hover {
    background-color: #059669;
  }
  .message {
    background: #d1fae5;
    border: 1px solid #10b981;
    padding: 12px 20px;
    margin-bottom: 15px;
    border-radius: 6px;
    font-weight: 600;
    color: #065f46;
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
    <a href="admin.php" class="menu-link">Dashboard</a>
    <a href="#" class="menu-link">Messages</a>
    <a href="logs.php" class="menu-link">Logs</a>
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

<!-- Main Content -->
<main>
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Admin Dashboard Overview</h1>
  </div>

  <!-- Cards -->
  <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="stat-card"><h3>Total Orders</h3><p><?= $totalOrders ?></p></div>
    <div class="stat-card"><h3>Total Revenue</h3><p>₱<?= number_format($totalRevenue, 2) ?></p></div>
    <div class="stat-card cursor-pointer" onclick="openUsersModal()"><h3>New Users</h3><p><?= $totalUsers ?></p>
</div>
    <div class="stat-card"><h3>Products</h3><p><?= $totalProducts ?></p></div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="chart-box bg-white shadow rounded-xl p-4" style="height:350px;">
    <canvas id="ordersPie"></canvas>
  </div>
  <div class="chart-box bg-white shadow rounded-xl p-4" style="height:350px;">
    <canvas id="revenueBar"></canvas>
  </div>
</div>

  <!-- Orders Table -->
  <div class="orders-container">
    <h2>Customer Orders</h2>
    <table class="orders-table" id="ordersTable">
      <thead><tr><th>Name</th><th>Contact</th><th>Address</th><th>Payment</th></tr></thead>
      <tbody>
        <?php if ($orderQuery->num_rows > 0): while($order = $orderQuery->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($order['full_name']) ?></td>
          <td>+63<?= htmlspecialchars($order['number']) ?></td>
          <td><?= htmlspecialchars($order['address']) ?></td>
          <td><?= htmlspecialchars($order['payment_method']) ?></td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="4" class="text-center">No orders found</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Registration Approvals -->
  <?php foreach ($approvalMessages as $msg): ?>
    <div class="p-3 bg-green-100 border border-green-400 rounded mb-3"><?= $msg ?></div>
  <?php endforeach; ?>

  <?php if ($pendingRegs->num_rows > 0): ?>
  <div class="orders-container">
    <h2>Pending Registrations</h2>
    <table class="orders-table" id="usersTable">
      <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Age</th><th>Birthday</th><th>Address</th><th>Contact</th><th>Registered</th><th>Action</th></tr></thead>
      <tbody>
        <?php while ($row = $pendingRegs->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['age']) ?></td>
          <td><?= htmlspecialchars($row['birthday']) ?></td>
          <td><?= htmlspecialchars($row['address']) ?></td>
          <td><?= htmlspecialchars($row['contact']) ?></td>
          <td><?= $row['created_at'] ?></td>
          <td>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="approve_id" value="<?= $row['id'] ?>">
              <button type="submit" class="approve-btn">Approve</button>
            </form>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="decline_id" value="<?= $row['id'] ?>">
              <button type="submit" class="decline-btn">Decline</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

  <!-- Users Modal -->
<div id="usersModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
  <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-3/4 lg:w-1/2 max-h-[80vh] overflow-y-auto p-6 relative">
    <button onclick="closeUsersModal()" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800">
      <i class="fas fa-times"></i>
    </button>
    <h2 class="text-xl font-bold mb-4">Registered Users</h2>
    <div id="usersContent" class="overflow-x-auto">
      <p class="text-gray-500">Loading...</p>
    </div>
  </div>
</div>

</main>

<script>
// PIE CHART
new Chart(document.getElementById('ordersPie'), {
  type: 'pie',
  data: {
    labels: <?= json_encode($pieLabels) ?>,
    datasets: [{
      data: <?= json_encode($pieData) ?>,
      backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF']
    }]
  },
  options: {
    maintainAspectRatio: false,
    responsive: true,
    plugins: {
      title: {
        display: true,
        text: 'Orders Distribution',
        font: { size: 16, weight: '600' },
        color: '#374151',
        padding: { top: 10, bottom: 10 } // ✅ fits nicely
      },
      legend: {
        position: 'bottom',
        labels: {
          font: { size: 12 },
          color: '#4B5563'
        }
      }
    }
  }
});

// LINE CHART
new Chart(document.getElementById('revenueBar'), {
  type: 'line',
  data: {
    labels: <?= json_encode($lineLabels) ?>,
    datasets: [{
      label: 'Revenue (₱)',
      data: <?= json_encode($lineData) ?>,
      borderColor: '#36A2EB',
      backgroundColor: 'rgba(54,162,235,0.2)',
      fill: true,
      tension: 0.4
    }]
  },
  options: {
    maintainAspectRatio: false,
    responsive: true,
    layout: { padding: { bottom: 0 } },
    scales: {
      x: {
        ticks: {
          font: { size: 11 },
          color: '#4B5563'
        }
      },
      y: {
        beginAtZero: true,
        ticks: {
          callback: value => '₱' + value,
          font: { size: 11 },
          color: '#4B5563'
        }
      }
    },
    plugins: {
      title: {
        display: true,
        text: 'Daily Revenue',
        font: { size: 16, weight: '600' },
        color: '#374151',
        padding: { top: 10, bottom: 10 } // ✅ keeps title inside
      },
      legend: {
        labels: {
          font: { size: 12 },
          color: '#374151'
        }
      }
    }
  }
});
</script>


<script>
function openUsersModal() {
    document.getElementById("usersModal").classList.remove("hidden");

    // Load user list dynamically from the correct folder
    fetch("data/fetch_users.php")
        .then(response => response.text())
        .then(data => {
            document.getElementById("usersContent").innerHTML = data;
        })
        .catch(err => {
            console.error("Fetch error:", err);
            document.getElementById("usersContent").innerHTML = 
                "<p class='text-red-500'>Error loading users.</p>";
        });
}

function closeUsersModal() {
    document.getElementById("usersModal").classList.add("hidden");
}
</script>
</body>
</html>