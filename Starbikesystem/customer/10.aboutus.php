<?php
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>About Us</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/stardesign.css">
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

    <!-- About Us Main Content Section -->
    <section id="top" class="py-16 md:py-24 bg-gray-50 rounded-xl shadow-inner mt-8 mx-auto container px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold text-center mb-12 text-gray-800">About Starbike Motor Company</h1>

        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6">Our Journey and Vision</h2>
            <p class="text-lg leading-relaxed mb-8 text-gray-700">
                Founded in [Year], Starbike Motor Company was born from a shared passion for two-wheeled exhilaration and a vision to innovate beyond conventional boundaries. We embarked on a mission to not just manufacture bikes, but to craft experiences that resonate with the spirit of every rider. Our journey began with a small team of dedicated engineers and designers, driven by the desire to push the limits of performance, safety, and sustainable mobility.
            </p>
            <p class="text-lg leading-relaxed mb-8 text-gray-700">
                From our humble beginnings, we have grown into a recognized leader in the motor industry, continuously investing in research and development to bring groundbreaking technologies and designs to life. We believe that every ride should be an adventure, a statement, and a testament to engineering excellence.
            </p>

            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 mt-12">Our Core Capabilities</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left mb-8">
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Cutting-Edge Engineering</h3>
                    <p class="text-gray-600">Our state-of-the-art facilities and a team of world-class engineers enable us to design and produce motorcycles and e-bikes with superior performance, efficiency, and durability. We utilize advanced simulation and testing methods to ensure every component meets the highest standards.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Sustainable Innovation</h3>
                    <p class="text-gray-600">We are committed to a greener future. Our e-bike division leads the way in developing powerful, long-range electric bikes that offer an eco-friendly alternative without compromising on the thrill of the ride. We also focus on sustainable manufacturing practices.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Precision Manufacturing</h3>
                    <p class="text-gray-600">Every Starbike is a masterpiece of precision. Our manufacturing processes incorporate rigorous quality control and attention to detail, from frame welding to final assembly, ensuring reliability and a flawless finish.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Customer-Centric Design</h3>
                    <p class="text-gray-600">We design with the rider in mind. Ergonomics, comfort, safety, and intuitive controls are at the forefront of our design philosophy, resulting in bikes that are as enjoyable to ride as they are beautiful to look at.</p>
                </div>
            </div>

            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 mt-12">Why You Should Trust Us</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Decades of Expertise</h3>
                    <p class="text-gray-600">Our leadership team and senior engineers collectively possess decades of experience in the automotive and motorcycle industries, bringing unparalleled knowledge and insight to every project.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Commitment to Safety</h3>
                    <p class="text-gray-600">Safety is paramount. All Starbike models undergo extensive testing and adhere to the strictest international safety standards, ensuring your peace of mind on every journey.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Transparent Processes</h3>
                    <p class="text-gray-600">We believe in transparency. From our supply chain to our customer service, we operate with integrity and openness, fostering trust with our community of riders.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Rider Community & Support</h3>
                    <p class="text-gray-600">When you choose Starbike, you join a global community. We offer comprehensive after-sales support, warranty programs, and a network of authorized service centers to keep you riding confidently.</p>
                </div>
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

  </body>
</html>