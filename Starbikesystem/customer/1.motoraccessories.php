<?php 
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";
// Fetch Motorcycle Accessories from products table
$result = $conn->query("SELECT * FROM products WHERE category = 'Motorcycle Accessories' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Accessories</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/stardesign.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<style>
.container {
  display: flex;
}
.shop-content {
  flex: 1;
  padding: 30px;
}
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
  padding: 40px;
}
.product-card {
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 4px 8px rgba(0,0,0,0.05);
  text-align: center;
  padding: 20px;
  transition: 0.3s ease-in-out;
}
.product-card img {
  width: 80px;
  height: 80px;
  margin: auto;
  object-fit: contain;
}
.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
.buy-btn {
  background-color: #22c55e;
  color: white;
  padding: 8px 16px;
  border-radius: 6px;
  border: none;
  margin-top: 10px;
  cursor: pointer;
  font-weight: bold;
}
.buy-btn:hover {
  background-color: #1da34a;
}
</style>

<body class="bg-gray-100 text-black">

  <!-- Topbar -->
  <header class="topbar">

    <!-- Menus dropdown -->
    <div class="menu-dropdown">
      <div class="dropdown">
        <button class="dropdown-btn">MOTORCYCLE <i class="fas fa-caret-down ml-1"></i></button>
        <div class="dropdown-content">
          <a href="../customer/1.motoraccessories.php">Accessories</a>
          <a href="../customer/2.motorunits.php">Units</a>
        </div>
      </div>
      <div class="dropdown">
        <button class="dropdown-btn">BICYCLE <i class="fas fa-caret-down ml-1"></i></button>
        <div class="dropdown-content">
          <a href="../customer/3.bikeunits.php">Units</a> 
          <a href="../customer/4.bikeaccessories.php">Accessories</a>
          <a href="../customer/5.bikeparts.php">Parts</a>
        </div>
      </div>
      <div class="dropdown">
        <button class="dropdown-btn">E-BIKE <i class="fas fa-caret-down ml-1"></i></button>
        <div class="dropdown-content">
          <a href="../customer/6.ebikeaccessories.php">Accessories</a>
          <a href="../customer/7.ebikeunits.php">Units</a>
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

    <!-- Logo -->
    <div class="logo-container">
      <a href="./dashboard.php">
        <img src="../img/starbike.png" alt="Starbike Logo" class="logo-img">
      </a>
    </div>
    
  </header>

  <!-- Main Content -->
  <main class="content">
    <div class="container">
      <main class="shop-content">
        <div class="grid grid-cols-4 gap-4">
          <?php while($row = $result->fetch_assoc()): ?>
            <div class="product-card">
              <img src="../admin/imgadd/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">

              <!-- Category -->
              <p style="color: gray; font-size: 14px; margin-top: 10px;">
                <?php echo htmlspecialchars($row['category']); ?>
              </p>

              <!-- Product Code -->
              <p style="color: #003399; font-size: 18px; font-weight: bold;">
                <?php echo htmlspecialchars($row['name']); ?>
              </p>

              <!-- Price -->
              <p style="color: black; font-size: 18px; font-weight: bold;">
                ₱<?php echo number_format($row['price'], 2); ?>
              </p>
            
            </div>
          <?php endwhile; ?>
        </div>
      </main>
    </div>

    
  </main>

</body>
</html>