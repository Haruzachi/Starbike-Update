<?php 
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";

// Fetch Motorcycle Accessories
$accessories = $conn->query("SELECT * FROM products WHERE category = 'Motorcycle Accessories' ORDER BY id DESC");

// Fetch Motorcycle Units
$units = $conn->query("SELECT * FROM products WHERE category = 'Motorcycle' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Admin Products</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
.sidebarmain {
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

.sidebarmain .logo-container {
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

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 30px;
}

.product-card {
  background: white;
  padding: 15px;
  text-align: center;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  transition: 0.3s;
}

.product-card:hover {
  transform: translateY(-4px);
}

.product-card img {
  width: 100%;
  height: 180px;
  object-fit: contain;
  margin-bottom: 10px;
}

.product-type {
  font-size: 14px;
  color: gray;
  margin-bottom: 5px;
}

.product-name {
  font-size: 16px;
  color: #0a1d4e;
  font-weight: bold;
}

    
  </style>
</head>

<body class="bg-gray-100 text-black">

 <!-- Sidebar -->
<aside class="sidebarmain">
  <div class="logo-container flex items-center justify-center space-x-3 px-4">
    <a href="admin.php" class="flex items-center space-x-3">
      <img src="../img/starbike.png" alt="Starbike Logo" class="w-12 h-12">
      <span class="text-xl font-bold">Admin Dashboard</span>
    </a>
  </div>
  <nav class="menu mt-6 flex-1">
    <a href="dashboard.php" class="menu-link">Dashboard</a>
    <a href="#" class="menu-link">Messages</a>
    <a href="logs.php" class="menu-link">Logs</a>
    <a href="ledger.php" class="menu-link">Ledger</a>
    <a href="#" class="menu-link">Products</a>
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
  <main class="content">
    <div class="container">
      <main class="shop-content">

       <!-- Motorcycle Units -->
  <div class="grid grid-cols-5 gap-7 mb-10">
    <?php while($row = $units->fetch_assoc()): ?>
      <div class="bg-white p-4 shadow rounded text-center">
        <img src="../admin/imgadd/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <p class="text-gray-500 text-sm"><?= $row['category'] ?></p>
        <h4 class="font-bold"><?= $row['name'] ?></h4>
        <p class="text-green-600 mb-2">₱<?= number_format($row['price']) ?></p>
        <form action="delete_product.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <input type="hidden" name="image" value="<?= $row['image'] ?>">
          <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
            <i class="fas fa-trash"></i> Delete
          </button>
        </form>
      </div>
    <?php endwhile; ?>
  

  <!-- Motorcycle Accessories -->
    <?php while($row = $accessories->fetch_assoc()): ?>
      <div class="bg-white p-4 shadow rounded text-center">
        <img src="../admin/imgadd/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <p class="text-gray-500 text-sm"><?= $row['category'] ?></p>
        <h4 class="font-bold"><?= $row['name'] ?></h4>
        <p class="text-green-600 mb-2">₱<?= number_format($row['price']) ?></p>
        <form action="delete_product.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <input type="hidden" name="image" value="<?= $row['image'] ?>">
          <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
            <i class="fas fa-trash"></i> Delete
          </button>
        </form>
      </div>
    <?php endwhile; ?>
  </div>

      </main>
    </div>
  </main>

</body>
</html>