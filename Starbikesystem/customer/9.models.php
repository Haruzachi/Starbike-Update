<?php 
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";
// Determine current page (default to 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Page titles and categories mapping
$pageData = [
    1 => ["title" => "Motorcycle Models", "categories" => ["Motorcycle"]],
    2 => ["title" => "Bicycle Models",    "categories" => ["Bicycle"]],
    3 => ["title" => "E-Bike Models",     "categories" => ["E-Bike"]]
];

// Ensure page number is valid
if (!array_key_exists($page, $pageData)) {
    $page = 1;
}

// Get current page title and categories
$currentTitle = $pageData[$page]["title"];
$categories = $pageData[$page]["categories"];

// Fetch products for the current page's categories
$placeholders = implode(',', array_fill(0, count($categories), '?'));
$sql = "SELECT * FROM products WHERE category IN ($placeholders) ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param(str_repeat('s', count($categories)), ...$categories);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Models</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/stardesign.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>

    .container { display: flex; }
    .shop-content { flex: 1; padding: 30px; }
    .product-grid {
      width: auto;
      height: auto;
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
      width: 1000px;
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
    .pagination {
    text-align: center;
    margin: 20px auto;
    display: flex;
    justify-content: center;
    gap: 8px;
  }
  .pagination a {
    background: #2563eb;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
  }
  .pagination a:hover {
    background: #1d4ed8;
  }
  @keyframes blink {
    0% { opacity: 1; }
    50% { opacity: 0.3; }
    100% { opacity: 1; }
  }
  .active-page {
    background: #ffffffff;
    animation: blink 1s infinite;
  }
  </style>
</head>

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
      <section id="top" 
           class="py-8 md:py-12 bg-gray-50 rounded-xl shadow-inner mt-8 mx-auto container px-4 
                  flex flex-col items-center min-h-[80vh]"> 
    <!-- ↑ min-h makes section taller so footer is lower -->

    <div class="shop-content max-w-6xl w-full">
      
      <!-- Title -->
      <h2 class="text-2xl font-bold text-center mt-6 mb-8">
        <?php echo htmlspecialchars($currentTitle); ?>
      </h2>

      <!-- Product Grid -->
      <div class="product-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 justify-items-center">
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="product-card bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
            <img src="../admin/imgadd/<?php echo htmlspecialchars($row['image']); ?>" 
                 alt="<?php echo htmlspecialchars($row['name']); ?>" 
                 class="w-full h-48 object-cover rounded">
            <h3 class="mt-4 text-lg font-semibold text-center">
              <?php echo htmlspecialchars($row['name']); ?>
            </h3>
          </div>
        <?php endwhile; ?>
      </div>

      <!-- Pagination -->
      <div class="flex justify-center mt-12">
        <nav class="flex space-x-2" aria-label="Pagination">
            <!-- Previous Button -->
            <a href="?page=<?php echo max(1, $page - 1); ?>" 
               class="relative inline-flex items-center px-4 py-2 text-sm font-medium 
                      text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
                Previous
            </a>

            <!-- Page Numbers -->
            <?php for ($i = 1; $i <= count($pageData); $i++): ?>
                <a href="?page=<?php echo $i; ?>" 
                   class="relative inline-flex items-center px-4 py-2 text-sm font-medium 
                          <?php echo $i == $page ? 'text-indigo-600 bg-indigo-50 border border-indigo-300 animate-pulse' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-100'; ?> rounded-lg">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <!-- Next Button -->
            <a href="?page=<?php echo min(count($pageData), $page + 1); ?>" 
               class="relative inline-flex items-center px-4 py-2 text-sm font-medium 
                      text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
                Next
            </a>
        </nav>
      </div>

    </div>
  </section>
  

  <footer class="bg-gray-800 text-gray-300 py-8 mt-8 rounded-t-xl shadow-xl">
    <div class="max-w-7xl mx-auto px-4 text-center">

        <!-- Links -->
        <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-8 mb-6">
            <a href="#" class="hover:text-white transition-colors duration-300">Privacy Policy</a>
            <a href="#" class="hover:text-white transition-colors duration-300">Terms of Service</a>
            <a href="#" class="hover:text-white transition-colors duration-300">Sitemap</a>
        </div>

        <!-- Social Media Icons -->
        <div class="flex justify-center space-x-6 mb-6">
            <!-- Facebook -->
            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M22.675 0h-21.35C.597 0 0 .597 0 1.325v21.351C0 23.403.597 24 
                             1.325 24h11.495v-9.294H9.692V11.41h3.128V8.797c0-3.1 
                             1.893-4.788 4.658-4.788 1.325 0 2.463.098 
                             2.794.142v3.24l-1.918.001c-1.505 0-1.796.716-1.796 
                             1.765v2.313h3.587l-.467 3.296h-3.12V24h6.116C23.403 
                             24 24 23.403 24 22.676V1.325C24 .597 23.403 0 22.675 0z"/>
                </svg>
            </a>
            <!-- Twitter -->
            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 4.557a9.83 9.83 0 0 1-2.828.775 
                             4.932 4.932 0 0 0 2.165-2.724c-.951.564-2.005.974-3.127 
                             1.195a4.92 4.92 0 0 0-8.384 4.482A13.957 
                             13.957 0 0 1 1.671 3.149 4.92 4.92 0 0 0 
                             3.195 9.723a4.902 4.902 0 0 1-2.229-.616v.062a4.923 
                             4.923 0 0 0 3.946 4.827 4.996 4.996 0 0 1-2.224.085 
                             4.933 4.933 0 0 0 4.604 3.417 9.867 9.867 0 0 1-6.102 
                             2.105c-.396 0-.79-.023-1.175-.069a13.945 
                             13.945 0 0 0 7.548 2.212c9.056 0 14.002-7.496 
                             14.002-13.986 0-.213-.005-.425-.014-.636A10.012 
                             10.012 0 0 0 24 4.557z"/>
                </svg>
            </a>
            <!-- Instagram -->
            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.056 
                             1.97.24 2.427.403a4.92 4.92 0 0 1 1.78 1.155 
                             4.92 4.92 0 0 1 1.155 1.78c.163.457.347 1.257.403 
                             2.427.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 
                             4.85c-.056 1.17-.24 1.97-.403 2.427a4.92 4.92 0 0 1-1.155 
                             1.78 4.92 4.92 0 0 1-1.78 1.155c-.457.163-1.257.347-2.427.403-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.056-1.97-.24-2.427-.403a4.92 4.92 0 0 1-1.78-1.155 4.92 4.92 0 0 1-1.155-1.78c-.163-.457-.347-1.257-.403-2.427C2.175 
                             15.747 2.163 15.367 2.163 12s.012-3.584.07-4.85c.056-1.17.24-1.97.403-2.427a4.92 4.92 0 0 1 1.155-1.78 
                             4.92 4.92 0 0 1 1.78-1.155c.457-.163 1.257-.347 2.427-.403C8.416 
                             2.175 8.796 2.163 12 2.163zm0-2.163C8.741 0 
                             8.332.014 7.052.072 5.775.13 4.897.304 
                             4.158.555a6.92 6.92 0 0 0-2.49 1.623A6.92 6.92 
                             0 0 0 .555 4.158c-.251.739-.425 1.617-.483 
                             2.894C.014 8.332 0 8.741 0 12c0 3.259.014 
                             3.668.072 4.948.058 1.277.232 2.155.483 
                             2.894a6.92 6.92 0 0 0 1.623 2.49 6.92 6.92 
                             0 0 0 2.49 1.623c.739.251 1.617.425 
                             2.894.483C8.332 23.986 8.741 24 12 24s3.668-.014 
                             4.948-.072c1.277-.058 2.155-.232 
                             2.894-.483a6.92 6.92 0 0 0 2.49-1.623 
                             6.92 6.92 0 0 0 1.623-2.49c.251-.739.425-1.617.483-2.894.058-1.28.072-1.689.072-4.948 
                             0-3.259-.014-3.668-.072-4.948-.058-1.277-.232-2.155-.483-2.894a6.92 6.92 
                             0 0 0-1.623-2.49A6.92 6.92 0 0 0 19.842.555c-.739-.251-1.617-.425-2.894-.483C15.668.014 
                             15.259 0 12 0z"/>
                    <path d="M12 5.838a6.162 6.162 0 1 0 0 12.324 
                             6.162 6.162 0 0 0 0-12.324zm0 
                             10.162a3.999 3.999 0 1 1 0-7.998 
                             3.999 3.999 0 0 1 0 7.998z"/>
                    <circle cx="18.406" cy="5.594" r="1.44"/>
                </svg>
            </a>
        </div>

        <!-- Copyright -->
        <p class="text-sm text-gray-400">&copy; 2025 Starbike Motor Company. All rights reserved.</p>
    </div>
</footer>
    
</main>


</body>
</html>