<?php
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Contact</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/stardesign.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" /> <!-- Added -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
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

  <!-- Contact Main Content Section -->
    <section id="top" class="py-16 md:py-24 bg-gray-50 rounded-xl shadow-inner mt-8 mx-auto container px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold text-center mb-12 text-gray-800">Get in Touch with Starbike</h1>

        <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Contact Information</h2>
                <div class="space-y-6">
                    <div>
                        <h3 class="font-semibold text-gray-700">Business Hours:</h3>
                        <p class="text-gray-600">Monday - Friday: 9:00 AM - 6:00 PM</p>
                        <p class="text-gray-600">Saturday: 10:00 AM - 4:00 PM</p>
                        <p class="text-gray-600">Sunday: Closed</p>
                    </div>
                    <p><strong>Phone</strong><br>+639853666399</p>
                    <p><strong>Email</strong><br>info@starbikeph.com</p>
                    <p><strong>Social Media</strong></p>
                    <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#"><i class="fab fa-instagram fa-lg"></i></a>
                    </div>
                    <p><strong>Address</strong><br>153 Quirino Avenue, Barangay Baclaran, Parañaque, Philippines</p>
                    <div id="leaflet-map" class="leaflet-map"></div>
                </div>
            </div>

            <!-- Contact Form -->
  <div class="inquiry-container">
  <div class="inquiry-left">
    <h2 class="inquiry-title">Inquiry Form</h2>
    <form class="inquiry-form">
      <input type="text" placeholder="Your name" required>
      <input type="email" placeholder="Your email" required>
      <input type="tel" placeholder="Your Phone Number" required>
      <textarea placeholder="Your message (optional)"></textarea>
      <button type="submit" class="submit-btn">SUBMIT</button>
    </form>
  </div>
  

</div>
    </section>

    <!-- Footer Section (consistent with other pages) -->
    <footer class="bg-gray-800 text-gray-300 py-8 mt-8 rounded-t-xl shadow-xl">
        <div class="container mx-auto px-4 text-center">
            <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-8 mb-6">
                <a href="#" class="hover:text-white transition-colors duration-300">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors duration-300">Terms of Service</a>
                <a href="#" class="hover:text-white transition-colors duration-300">Sitemap</a>
            </div>
            <div class="flex justify-center space-x-6 mb-6">
                <!-- Social Media Icons (placeholders) -->
                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.44c1.86-.5 3.37-1.74 3.75-3.5h-1.92c-.17.82-.7 1.5-1.44 1.88-.74.37-1.6.43-2.4-.19-.8-.62-1.2-1.55-1.07-2.48.13-.93.75-1.7 1.6-2.1.84-.4 1.8-.4 2.64-.1.84.3 1.5.8 1.9 1.5h1.9c-.38-2.3-1.8-3.9-3.75-4.5-2-.6-4.3-.4-6 .6-1.6 1.1-2.6 2.8-2.6 4.6 0 1.8 1 3.5 2.6 4.6 1.6 1.1 3.9 1.3 6 .6zM17 12c-2.4-.2-4.5 1-5.6 3.1-.3.5-.5 1-.6 1.6h1.9c.07-.3.2-.5.3-.7.5-.8 1.4-1.3 2.5-1.3s2 .5 2.5 1.3c.1.2.2.4.3.7h1.9c-.1-2.1-1.3-3.8-3.4-4z"/></svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm3.707 9.293L12 14.999l-3.707-3.707a1 1 0 011.414-1.414L12 12.586l2.293-2.293a1 1 0 011.414 1.414z"/></svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 0H5a5 5 0 00-5 5v14a5 5 0 005 5h14a5 5 0 005-5V5a5 5 0 00-5-5zm-7 18.5a6.5 6.5 0 110-13 6.5 6.5 0 010 13z"/></svg>
                </a>
            </div>
            <p>&copy; 2025 Starbike Motor Company. All rights reserved.</p>
        </div>
    </footer>
  </main>


  <script>
  // Leaflet Map Setup
  var map = L.map('leaflet-map').setView([14.7251, 121.0389], 16); // Baclaran, Parañaque

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  L.marker([14.7251, 121.0389]).addTo(map)
    .bindPopup('Starbike Location')
    .openPopup();
</script>
  </body>
</html>