<?php
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";
// Count products for each category
$counts = [];
$query = $conn->query("SELECT category, COUNT(*) as total FROM products GROUP BY category");
while ($row = $query->fetch_assoc()) {
    $counts[$row['category']] = $row['total'];
}

// Fetch products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/stardesign.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<style>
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

  <main class="content">
  <section id="top" class="py-8 md:py-12 bg-gray-50 rounded-xl shadow-inner mt-8 mx-auto container px-4">

  <div class="flex flex-col lg:flex-row gap-8">

    <!-- Left Sidebar - Categories & Search -->
    <aside class="flex-shrink-0 w-full lg:w-72 bg-white p-6 rounded-xl shadow-lg border border-gray-200 break-words">
      <div class="mb-6 relative">
        <input type="text" placeholder="Search products..." class="w-full p-3 pl-10 pr-4 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" id="searchInput" />
        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
      </div>

      <h2 class="text-xl font-semibold mb-4 text-gray-800">Categories</h2>
      <ul class="space-y-3 text-gray-700">
        <li><a href="2.motorunits.php" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Motorcycle Units (<?php echo $counts['Motorcycle'] ?? 0; ?>)</a></li>
        <li><a href="1.motoraccessories.php" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Motorcycle Accessories (<?php echo $counts['Motorcycle Accessories'] ?? 0; ?>)</a></li>

        <li><a href="3.bikeunits.php" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Bicycle Units (<?php echo $counts['Bicycle'] ?? 0; ?>)</a></li>
        <li><a href="4.bikeaccessories.php" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Bicycle Accessories (<?php echo $counts['Bicycle Accessories'] ?? 0; ?>)</a></li>
        <li><a href="5.bikeparts.php" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Bicycle Parts (<?php echo $counts['Bicycle Parts'] ?? 0; ?>)</a></li>

        <li><a href="7.ebikeunits.php" class="block hover:text-indigo-600 transition-colors duration-200 py-1">E-Bike Units (<?php echo $counts['E-Bike'] ?? 0; ?>)</a></li>
        <li><a href="6.ebikeaccessories.php" class="block hover:text-indigo-600 transition-colors duration-200 py-1">E-Bike Accessories (<?php echo $counts['E-Bike Accessories'] ?? 0; ?>)</a></li>

        <!-- You can add more categories dynamically or manually here -->
      </ul><br>

      <h2 class="text-xl font-semibold mb-4 text-gray-800">Brands</h2>
      <ul class="space-y-2 text-gray-700">
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Afreda </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Alps </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Chop Chop </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Exustar </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Honda </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Kawasaki </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Maru </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Maruishi </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Motocase </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Motomo </a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Nutshells</a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Sbc Helmet</a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Suzuki</a></li>
        <li><a href="" class="block hover:text-indigo-600 transition-colors duration-200 py-1">Yamaha</a></li>

        <!-- You can add more categories dynamically or manually here -->
      </ul>

    </aside>

    <!-- Right Main Content - Product Grid -->
    <main class="w-full lg:w-3/4">
      <div class="flex justify-between items-center mb-8 w-full">
    <p class="text-gray-700">
        Showing <?php echo count($products); ?> results
    </p>

    <div class="relative inline-block text-gray-700">
        <select class="block appearance-none bg-white border border-gray-300 rounded-full py-2 pl-4 pr-8 leading-tight focus:outline-none focus:bg-white focus:border-gray-500 shadow-sm" id="sortSelect">
            <option value="default">Default sorting</option>
            <option value="popularity">Sort by popularity</option>
            <option value="rating">Sort by average rating</option>
            <option value="latest">Sort by latest</option>
            <option value="price-asc">Sort by price: low to high</option>
            <option value="price-desc">Sort by price: high to low</option>
        </select>

        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 6.757 7.586 5.343 9z"/>
            </svg>
        </div>
    </div>
</div>

      <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:ml-8">
        <?php foreach ($products as $row): 
          $formatted_price = '₱' . number_format($row['price'], 2);
        ?>
          <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden product-card" data-name="<?php echo htmlspecialchars(strtolower($row['name'])); ?>" data-price="<?php echo $row['price']; ?>">
            <img src="../admin/imgadd/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-48 object-cover object-center" />
            <div class="p-4">
              <p class="text-sm text-gray-500 mb-1"><?php echo htmlspecialchars($row['category']); ?></p>
              <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($row['name']); ?></h3>
              <p class="text-xl font-bold text-indigo-600 mt-2"><?php echo $formatted_price; ?></p>
              <button 
                onclick="openCheckout('<?php echo $row['id']; ?>', '<?php echo htmlspecialchars(addslashes($row['name'])); ?>', '<?php echo $row['price']; ?>', '<?php echo htmlspecialchars($row['image']); ?>')" 
                class="mt-4 w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition"
              >
                Buy Now
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </main>
  </div>
</section>

<!-- Checkout Modal -->
<div id="checkoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
    <button onclick="closeCheckout()" class="absolute top-2 right-3 text-gray-500 hover:text-black text-xl">&times;</button>
    <h2 class="text-xl font-bold mb-4">Checkout</h2>
    <div class="flex items-center gap-4 mb-4">
        <img id="checkoutImage" src="" class="w-20 h-20 object-contain border rounded" alt="">
        <div>
            <p id="checkoutName" class="font-semibold"></p>
            <p>₱<span id="checkoutPrice"></span></p>
        </div>
    </div>
    <form action="./data/process_checkout.php" method="POST">
        <input type="hidden" name="product_id" id="checkoutProductId">
        <div class="mb-3">
            <label class="block mb-1 text-sm font-medium">Full Name</label>
            <input type="text" name="full_name" class="w-full border p-2 rounded" required>
        </div>
        <div class="mb-3">
    <label class="block mb-1 text-sm font-medium">Contact</label>
    <div class="flex">
        <span class="bg-gray-200 border border-r-0 p-2 rounded-l">+63</span>
        <input 
            type="number" 
            name="number" 
            id="contactNumber" 
            class="w-full border p-2 rounded-r" 
            required 
            placeholder="9123456789"
        >
    </div>
</div>
        <div class="mb-3">
            <label class="block mb-1 text-sm font-medium">Address</label>
            <textarea name="address" class="w-full border p-2 rounded" required></textarea>
        </div>
        <div class="mb-3">
            <label class="block mb-1 text-sm font-medium">Payment Method</label>
            <select name="payment_method" class="w-full border p-2 rounded" required>
                <option value="">Select</option>
                <option value="COD">Cash on Delivery</option>
                <option value="GCash">GCash</option>
            </select>
        </div>
        <button type="submit" class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-600">Confirm Purchase</button>
    </form>
  </div>
</div>


<footer class="bg-gray-800 text-gray-300 py-8 mt-8 rounded-t-xl shadow-inner">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <!-- Links -->
    <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-8 mb-6">
      <a href="#" class="hover:text-white transition-colors duration-300">Privacy Policy</a>
      <a href="#" class="hover:text-white transition-colors duration-300">Terms of Service</a>
      <a href="#" class="hover:text-white transition-colors duration-300">Sitemap</a>
    </div>

    <!-- Social Media Icons -->
    <div class="flex justify-center space-x-6 mb-6">
      <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300" aria-label="Social Media 1">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M8.29 20.44c1.86-.5 3.37-1.74 3.75-3.5h-1.92c-.17.82-.7 1.5-1.44 1.88-.74.37-1.6.43-2.4-.19-.8-.62-1.2-1.55-1.07-2.48.13-.93.75-1.7 1.6-2.1.84-.4 1.8-.4 2.64-.1.84.3 1.5.8 1.9 1.5h1.9c-.38-2.3-1.8-3.9-3.75-4.5-2-.6-4.3-.4-6 .6-1.6 1.1-2.6 2.8-2.6 4.6 0 1.8 1 3.5 2.6 4.6 1.6 1.1 3.9 1.3 6 .6zM17 12c-2.4-.2-4.5 1-5.6 3.1-.3.5-.5 1-.6 1.6h1.9c.07-.3.2-.5.3-.7.5-.8 1.4-1.3 2.5-1.3s2 .5 2.5 1.3c.1.2.2.4.3.7h1.9c-.1-2.1-1.3-3.8-3.4-4z"/>
        </svg>
      </a>
      <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300" aria-label="Social Media 2">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm3.707 9.293L12 14.999l-3.707-3.707a1 1 0 011.414-1.414L12 12.586l2.293-2.293a1 1 0 011.414 1.414z"/>
        </svg>
      </a>
      <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300" aria-label="Social Media 3">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M19 0H5a5 5 0 00-5 5v14a5 5 0 005 5h14a5 5 0 005-5V5a5 5 0 00-5-5zm-7 18.5a6.5 6.5 0 110-13 6.5 6.5 0 010 13z"/>
        </svg>
      </a>
    </div>

    <p class="text-sm">&copy; 2025 Starbike Motor Company. All rights reserved.</p>
  </div>
</footer>
    
  </main>

<script>
function openCheckout(id, name, price, image) {
    document.getElementById('checkoutProductId').value = id;
    document.getElementById('checkoutName').textContent = name;
    document.getElementById('checkoutPrice').textContent = price;
    document.getElementById('checkoutImage').src = '../admin/imgadd/' + image; // <-- fix path here
    document.getElementById('checkoutModal').classList.remove('hidden');
    document.getElementById('checkoutModal').classList.add('flex');
}

function closeCheckout() {
    document.getElementById('checkoutModal').classList.add('hidden');
    document.getElementById('checkoutModal').classList.remove('flex');
}

document.getElementById('contactNumber').addEventListener('input', function() {
    if (this.value.startsWith('0')) {
        this.value = this.value.replace(/^0+/, '');
    }
});

// Optional: Implement live search filtering
document.getElementById('searchInput').addEventListener('input', function() {
  const search = this.value.toLowerCase();
  const products = document.querySelectorAll('.product-card');
  products.forEach(product => {
    const name = product.getAttribute('data-name');
    if (name.includes(search)) {
      product.style.display = '';
    } else {
      product.style.display = 'none';
    }
  });
});

// Optional: Implement sorting by price ascending/descending
document.getElementById('sortSelect').addEventListener('change', function() {
  const grid = document.getElementById('productsGrid');
  const products = Array.from(grid.children);

  if(this.value === 'price-asc') {
    products.sort((a, b) => parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price')));
  } else if(this.value === 'price-desc') {
    products.sort((a, b) => parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price')));
  } else {
    // default or others: keep original order or implement as needed
    return;
  }

  // Append sorted products
  products.forEach(p => grid.appendChild(p));
});
</script>



</body>
</html>
