<?php
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";

// Motorcycle overall count (Motorcycle + Motorcycle Accessories)
$result = $conn->query("
    SELECT COUNT(*) as total 
    FROM products 
    WHERE category IN ('Motorcycle', 'Motorcycle Accessories')
");
$row = $result->fetch_assoc();
$counts['MotorcycleOverall'] = $row['total'];

// Bicycle overall count (Bicycle + Bicycle Accessories + Bicycle Parts)
$result = $conn->query("
    SELECT COUNT(*) as total 
    FROM products 
    WHERE category IN ('Bicycle', 'Bicycle Accessories', 'Bicycle Parts')
");
$row = $result->fetch_assoc();
$counts['BicycleOverall'] = $row['total'];

// E-Bike overall count (E-Bike + E-Bike Accessories)
$result = $conn->query("
    SELECT COUNT(*) as total 
    FROM products 
    WHERE category IN ('E-Bike', 'E-Bike Accessories')
");
$row = $result->fetch_assoc();
$counts['EBikeOverall'] = $row['total'];

// Sorting logic
$sort = $_GET['sort'] ?? '';

switch ($sort) {
    case 'price_asc':
        $orderBy = "ORDER BY price ASC";
        break;
    case 'price_desc':
        $orderBy = "ORDER BY price DESC";
        break;
    case 'name_asc':
        $orderBy = "ORDER BY name ASC";
        break;
    case 'name_desc':
        $orderBy = "ORDER BY name DESC";
        break;
    default:
        $orderBy = "ORDER BY id DESC"; // Default: newest first
}

// Fetch products from DB
$products = []; // Always initialize
$result = $conn->query("SELECT * FROM products $orderBy");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$totalProducts = count($products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Admin Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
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
  margin-left: 40px;
  padding: 20px;
  flex: 1;
}

/* Modal background */
.close {
  float: right;
  font-size: 24px;
  cursor: pointer;
}

.sidebar h3{
  margin-bottom: 5px;
}
.container {
  display: flex;
}

.sidebar {
  width: 280px;
  height: auto;
  background: white;
  padding: 20px;
  border-right: 1px solid #ddd;
}

.search-bar {
  display: flex;
  margin-bottom: 20px;
}

.search-bar input {
  flex: 1;
  border: 1px solid #ccc;
  border-radius: 4px 0 0 4px;
}

.search-bar button {
  padding: 8px 12px;
  background: black;
  color: white;
  border: none;
  border-radius: 0 4px 4px 0;
}

.category-list {
  list-style: none;
  padding-left: 0;
}

.category-list li {
  margin-bottom: 10px;
}

.category-list a {
  color: #0a1d4e;
  text-decoration: none;
  font-weight: 500;
}

.shop-content {
  flex: 1;
  padding: 30px;
}

.shop-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

.shop-header h2 {
  font-size: 24px;
}

.sort-box {
  display: flex;
  align-items: center;
  gap: 20px;
}

.sort-box select {
  padding: 6px 10px;
  border-radius: 4px;
  border: 1px solid #ccc;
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

.modal {
    position: fixed;
    inset: 0;
    z-index: 50;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Hide modal initially */
.hidden {
    display: none;
}

/* Modal content box */
.modal-content {
    background-color: white;
    border-radius: 0.5rem;
    width: 24rem;
    max-width: 100%;
    padding: 1.5rem;
    
    /* Centering */
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

/* Close button */
.close-btn {
    position: absolute;
    top: 0.75rem;
    right: 0.75rem;
    font-size: 1.25rem;
    font-weight: bold;
    background: none;
    border: none;
    cursor: pointer;
}

/* Modal heading */
.modal-content h2 {
    font-size: 1.125rem;
    font-weight: bold;
    margin-bottom: 1rem;
}

/* Form styles */
.product-form {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

/* Inputs and select */
.product-form input,
.product-form select {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #ccc;
    border-radius: 0.25rem;
    box-sizing: border-box;
}

/* Submit button */
.product-form button {
    background-color: #22c55e; /* green-500 */
    color: white;
    padding: 0.5rem;
    border-radius: 0.25rem;
    border: none;
    cursor: pointer;
    transition: background-color 0.2s;
}

.product-form button:hover {
    background-color: #16a34a; /* green-600 */
}
 /* Right Sidebar */
    .rightbar {
      width: 280px;
      position: fixed;
      top: 0;
      right: 0;
      height: 100%;
      background: #ffffff;
      border-left: 1px solid #e5e7eb;
      padding: 20px;
      overflow-y: auto;
    }
    main.content {
      margin-left: 240px; /* left admin sidebar */
      margin-right: 280px; /* right sidebar */
      padding: 20px;
      flex: 1;
    }
    .modal { position: fixed; inset: 0; z-index: 50; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; }
    .hidden { display: none; }
    .modal-content { background: white; border-radius: 0.5rem; width: 24rem; padding: 1.5rem; position: relative; }
    .close-btn { position: absolute; top: 0.75rem; right: 0.75rem; font-size: 1.25rem; cursor: pointer; border: none; background: none; }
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


<main class="content">
<section class=" mx-auto container">

<div class="flex">
    <!-- Main Shop Content -->
    <main class="flex-1 p-6">
        <div class="max-w-6xl mx-auto">
            <!-- Header row -->
            <div class="flex justify-between items-center mb-8">
                <!-- Left side: Showing results -->
                <p class="text-gray-700">Showing <?= count($products); ?> results</p>

            </div>

            <!-- Product Grid -->
            <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
                <?php foreach ($products as $row): ?>
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <img src="imgadd/<?= htmlspecialchars($row['image']); ?>" 
                             alt="<?= htmlspecialchars($row['name']); ?>" 
                             class="w-full h-48 object-cover">
                        <div class="p-4">
                            <p class="text-sm text-gray-500"><?= htmlspecialchars($row['category']); ?></p>
                            <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($row['name']); ?></h3>
                            <p class="text-xl font-bold text-indigo-600 mt-2">₱<?= number_format($row['price']); ?></p>
                            <form action="./data/delete_product.php" method="POST" class="mt-4" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                <input type="hidden" name="image" value="<?= htmlspecialchars($row['image']); ?>">
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg w-full">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <!-- Right Sidebar -->
<aside class="rightbar">

<!-- Search -->
  <div class="mb-6 relative">
    <input type="text" placeholder="Search products..." class="w-full p-3 pl-10 pr-4 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" id="searchInput" />
    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
    </svg>
  </div>

  <!-- Default Sorting -->
  <div class="mb-6">
    <label class="block text-gray-700 font-semibold mb-2">Default Sorting</label>
    <form method="GET">
      <select name="sort" id="sortSelect" onchange="this.form.submit()" 
        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">Default sorting</option>
        <option value="price_asc" <?= ($sort == 'price_asc') ? 'selected' : '' ?>>Sort by price: Low to High</option>
        <option value="price_desc" <?= ($sort == 'price_desc') ? 'selected' : '' ?>>Sort by price: High to Low</option>
        <option value="name_asc" <?= ($sort == 'name_asc') ? 'selected' : '' ?>>Sort by name: A-Z</option>
        <option value="name_desc" <?= ($sort == 'name_desc') ? 'selected' : '' ?>>Sort by name: Z-A</option>
      </select>
    </form>
  </div>

  <!-- Add Product Button -->
  <div class="mb-6">
    <button id="addBtn" class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg flex items-center justify-center gap-2">
      <i class="fas fa-plus"></i> Add Product
    </button>
  </div>

  <!-- Categories -->
  <h2 class="text-xl font-semibold mb-4 text-gray-800">Categories</h2>
  <ul class="space-y-3 text-gray-700 mb-6">
    <li>Motorcycle Overall (<?= $counts['MotorcycleOverall'] ?? 0; ?>)</li>
    <li>Bicycle Overall (<?= $counts['BicycleOverall'] ?? 0; ?>)</li>
    <li>E-Bike Overall (<?= $counts['EBikeOverall'] ?? 0; ?>)</li>
  </ul>
  <!-- Brands -->
  <h2 class="text-xl font-semibold mb-4 text-gray-800">Brands</h2>
  <ul class="space-y-2 text-gray-700">
    <li>Afreda</li><li>Alps</li><li>Chop Chop</li><li>Exustar</li><li>Honda</li><li>Kawasaki</li>
    <li>Maru</li><li>Maruishi</li><li>Motocase</li><li>Motomo</li><li>Nutshells</li><li>Sbc Helmet</li>
    <li>Suzuki</li><li>Yamaha</li>
  </ul>
</aside>

<!-- Add Product Modal -->
<div id="addModal" class="modal hidden">
  <div class="modal-content">
    <button id="closeModal" class="close-btn">&times;</button>
    <h2 class="text-xl font-bold mb-4">Add New Product</h2>
    <form action="./data/add_product.php" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3">
      <select name="category" required class="border p-2 rounded">
        <option value="Motorcycle">Motorcycle</option>
        <option value="Motorcycle Accessories">Motorcycle Accessories</option>
        <option value="Bicycle">Bicycle</option>
        <option value="Bicycle Accessories">Bicycle Accessories</option>
        <option value="Bicycle Parts">Bicycle Parts</option>
        <option value="E-Bike">E-Bike</option>
        <option value="E-Bike Accessories">E-Bike Accessories</option>
      </select>
      <input type="text" name="name" placeholder="Product Name" required class="border p-2 rounded">
      <input type="text" name="price" id="price" placeholder="Price (₱)" required class="border p-2 rounded">
      <input type="file" name="image" accept="image/*" required>
      <button type="submit" class="bg-green-500 hover:bg-green-600 text-white py-2 rounded">Save Product</button>
    </form>
  </div>
</div>

<!-- Add Product Modal -->
<div id="addModal" class="modal hidden">
    <div class="modal-content">
        <!-- Close button -->
        <button id="closeModal" class="close-btn">&times;</button>

        <h2>Add New Product</h2>

        <form action="./data/add_product.php" method="POST" enctype="multipart/form-data" class="product-form">
            <label>Category</label>
            <select name="category" required>
                <option value="Motorcycle">Motorcycle</option>
                <option value="Motorcycle Accessories">Motorcycle Accessories</option>
                <option value="Bicycle">Bicycle</option>
                <option value="Bicycle Accessories">Bicycle Accessories</option>
                <option value="Bicycle Parts">Bicycle Parts</option>
                <option value="E-Bike">E-Bike</option>
                <option value="E-Bike Accessories">E-Bike Accessories</option>
            </select>

            <label>Product Name</label>
            <input type="text" name="name" required>

            <label>Price (₱)</label>
            <input type="text" name="price" id="price" required>

            <label>Image</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit">Save Product</button>
        </form>
    </div>
</div>

<script>
// Modal Logic
const modal = document.getElementById('addModal');
const addBtn = document.getElementById('addBtn');
const closeModal = document.getElementById('closeModal');

addBtn.onclick = () => modal.style.display = 'block';
closeModal.onclick = () => modal.style.display = 'none';
window.onclick = (e) => { if (e.target == modal) modal.style.display = 'none'; }

// Price formatting with commas
document.getElementById('price').addEventListener('input', function(e) {
    let value = e.target.value.replace(/,/g, '');
    if (!isNaN(value) && value !== '') {
        e.target.value = parseFloat(value).toLocaleString('en-PH');
    } else {
        e.target.value = '';
    }
});
</script>

</div>
</main>
</body>
</html>