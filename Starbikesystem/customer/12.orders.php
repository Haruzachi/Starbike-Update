<?php
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";

// ✅ Secure query using prepared statements
$result = $conn->query("SELECT * FROM checkout ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Order</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/stardesign.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-black">

  <!-- ✅ Topbar -->
  <header class="topbar">
    <div class="menu-dropdown">
      <div class="dropdown">
        <button class="dropdown-btn">MOTORCYCLE <i class="fas fa-caret-down ml-1"></i></button>
        <div class="dropdown-content">
          <a href="1.motoraccessories.php">Accessories</a>
          <a href="2.motorunits.php">Units</a>
        </div>
      </div>

      <div class="dropdown">
        <button class="dropdown-btn">BICYCLE <i class="fas fa-caret-down ml-1"></i></button>
        <div class="dropdown-content">
          <a href="3.bikeunits.php">Units</a> 
          <a href="4.bikeaccessories.php">Accessories</a>
          <a href="5.bikeparts.php">Parts</a>
        </div>
      </div>

      <div class="dropdown">
        <button class="dropdown-btn">E-BIKE <i class="fas fa-caret-down ml-1"></i></button>
        <div class="dropdown-content">
          <a href="6.ebikeaccessories.php">Accessories</a>
          <a href="7.ebikeunits.php">Units</a>
        </div>
      </div>

      <div class="dropdown">
        <button class="dropdown-btn">SHOP <i class="fas fa-caret-down ml-1"></i></button>
        <div class="dropdown-content">
          <a href="8.shop.php">Shop</a>
          <a href="12.orders.php">Order</a>
          <a href="9.models.php">Models</a>
        </div>
      </div>

      <div class="dropdown">
  <button class="dropdown-btn">
    SETTING <i class="fas fa-caret-down ml-1"></i>
  </button>
  <div class="dropdown-content">
    <?php if (isset($_SESSION['user'])): ?>
      <a href="../auth/logout.php">Logout</a>
      <a href="../customer/10.aboutus.php">About Us</a>
      <a href="../customer/11.contact.php">Contact</a>
    <?php else: ?>
      <a href="./auth/login.php">Login</a>
      <a href="./auth/register.php">Register</a>
      <a href="./customer/10.aboutus.php">About Us</a>
      <a href="./customer/11.contact.php">Contact</a>
    <?php endif; ?>
  </div>
</div>
    </div>

    <div class="logo-container">
      <a href="./dashboard.php">
        <img src="../img/starbike.png" alt="Starbike Logo" class="logo-img">
      </a>
    </div>
  </header>

  <!-- ✅ Orders Table -->
  <main class="p-6">
    <h1 class="text-2xl font-bold mb-4">My Orders</h1>

    <div class="overflow-x-auto">
      <table class="table-auto w-full border border-gray-300">
        <thead>
          <tr class="bg-gray-200 text-left">
            <th class="p-2 border">Full Name</th>
            <th class="p-2 border">Product</th>
            <th class="p-2 border">Price</th>
            <th class="p-2 border">Date</th>
            <th class="p-2 border">Status</th>
            <th class="p-2 border">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr class="hover:bg-gray-50">
                <!-- ✅ Full Name -->
                <td class="p-2 border"><?php echo htmlspecialchars($row['full_name']); ?></td>
                
                <!-- ✅ Product -->
                <td class="p-2 border"><?php echo htmlspecialchars($row['product_name']); ?></td>
                
                <!-- ✅ Price -->
                <td class="p-2 border">₱<?php echo number_format($row['product_price'], 2); ?></td>
                
                <!-- ✅ Order Date -->
                <td class="p-2 border"><?php echo htmlspecialchars($row['order_date']); ?></td>
                
                <!-- ✅ Status -->
                <td class="p-2 border">
                  <?php if ($row['status'] === 'Pending'): ?>
                    <span class="text-yellow-600 font-bold">Pending</span>
                  <?php elseif ($row['status'] === 'Approved'): ?>
                    <span class="text-green-600 font-bold">Approved</span>
                  <?php else: ?>
                    <span class="text-red-600 font-bold">Rejected</span>
                  <?php endif; ?>
                </td>
                
                <!-- ✅ Action Button -->
                <td class="p-2 border text-center">
                  <?php if ($row['status'] === 'Approved'): ?>
                    <a href="../staff/data/view_ledger.php?checkout_id=<?php echo $row['id']; ?>" 
                       class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                      View ORCR
                    </a>
                  <?php else: ?>
                    <span class="text-gray-500 italic">Not Available</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="p-4 text-center text-gray-600">No orders found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>