<?php
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";

$showFadeIn = !isset($_SESSION['fade_shown_main']);
$_SESSION['fade_shown_main'] = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Dashboard - User</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <link rel="stylesheet" href="../css/stardesign.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<style>

  body {
      opacity: 0;
      transition: opacity 5s ease;
  }
  body.fade-in {
      opacity: 1;
  }

  .star-section {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 40px;
  max-width: 1400px;
  margin: 0 auto;
  flex-wrap: wrap;
}

.star-text {
  flex: 1 1 45%;
  padding-right: 20px;
}

.star-text h1 {
  font-size: 33px;
  margin-bottom: 15px;
}

.star-text p {
  font-size: 18px;
  margin-bottom: 10px;
  line-height: 1.6;
}

.star-button {
  display: inline-block;
  margin-top: 20px;
  padding: 12px 24px;
  background-color: #000;
  color: #fff;
  text-decoration: none;
  font-weight: bold;
  border-radius: 5px;
  transition: background-color 0.3s ease;
}

.star-button:hover {
  background-color: #333;
}

.star-button span {
  margin-left: 8px;
}

.star-image {
  flex: 1 1 50%;
  text-align: center;
}

.star-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
  .why-starbike {
  background: linear-gradient(to bottom, #c40000, #640000);
  color: white;
  text-align: center;
  justify-items: center;
  padding: 60px 20px;
    margin-left: auto;  /* mx-auto centers horizontally */
    margin-right: auto;
    padding-left: 1rem; /* px-4 = padding x-axis = 1rem */
    padding-right: 1rem;
}

.why-starbike h2 {
  font-size: 36px;
  font-weight: bold;
  margin-bottom: 10px;
}

.why-starbike .subtitle {
  font-size: 18px;
  margin-bottom: 40px;
}

.features {
  display: flex;
  justify-content: center;
  align-items: stretch;
  gap: 30px;
  flex-wrap: wrap;
}

.feature {
  max-width: 250px;
  flex: 1 1 250px;
}

.feature .icon {
  font-size: 28px;
  margin-bottom: 12px;
  background: white;
  color: #c40000;
  width: 45px;
  height: 45px;
  border-radius: 50%;
  margin: 0 auto 15px auto;
  display: flex;
  align-items: center;
  justify-content: center;
}

.feature h3 {
  font-size: 14px;
  letter-spacing: 1px;
  text-transform: uppercase;
  margin-bottom: 10px;
}

.feature p {
  font-size: 14px;
  line-height: 1.5;
}

.divider {
  width: 1px;
  background-color: rgba(255, 255, 255, 0.2);
}
/* ---------------------------------------------------------------------------------------------------------------------------------------------------*/

  .carousel-container {
  overflow: hidden;
  width: 100%;
  max-width: none;
  margin: 0 auto;
  padding: 0 20px; /* optional padding so cards don't touch screen edges */
}

.cardground2 {
background: linear-gradient(90deg,rgba(255, 255, 255, 0.51) 0%, rgba(255, 255, 255, 0.51) 50%, rgb(255, 255, 255, 0.51) 100%);
padding: 20px;
font-size: 26px;
display: flex;
justify-content: center;
}

    .carousel-track {
        display: flex;
        transition: transform 0.5s ease-in-out;
    }

    .card {
      height: auto;
        width: 1200px;
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        margin: 10px;
    }

    .card img {
        max-width: 100%;
        max-height: 120px;
    }


   .carousel-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.9);
    border: none;
    cursor: pointer;
    font-size: 20px;
    padding: 8px 12px;
    border-radius: 50%;
    transition: background 0.3s ease;
}

    .carousel-btn:hover {
        background: white;
    }

/* ---------------------------------------------------------------------------------------------------------------------------------------------------*/
.cardground3 {
background: linear-gradient(90deg,rgba(255, 255, 255, 0.51) 0%, rgba(255, 255, 255, 0.51) 50%, rgb(255, 255, 255, 0.51) 100%);
padding: 20px;
font-size: 26px;
display: flex;
justify-content: center;
position: relative;
}
   .carousel-container4 {
  overflow: hidden;
  width: 100%;
  max-width: none;
  margin: 0 auto;
  padding: 0 20px; /* optional padding so cards don't touch screen edges */
}

  .carousel-track4 {
    display: flex;
    transition: transform 0.5s ease-in-out;
    gap: 15px;
  }

  .card4 {
  position: relative;
  height: 200px; /* bigger height */
  overflow: hidden;
  width: 20%;
  border-radius: 3px;
  cursor: pointer;
}

.card4 img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

  .overlay4 {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background: rgba(139, 0, 0, 0.6);
    display: flex;
    align-items: center;
    padding-left: 10px;
    color: white;
    font-family: Arial, Helvetica, sans-serif;
  }

  .carousel-btn4 {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0,0,0,0.5);
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    padding: 8px 12px;
    border-radius: 50%;
    z-index: 2;
  }


.perspective-1000 {
    perspective: 1000px;
  }
  .transform-style-preserve-3d {
    transform-style: preserve-3d;
  }
  .testimonial-card {
    position: absolute;
    width: 280px;
    background: white;
    padding: 1.5rem;
    border-radius: 0.75rem;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
    cursor: pointer;
    transition: transform 0.7s ease, z-index 0.7s ease;
  }
  .center {
  transform: translateX(0) translateZ(0) scale(1.05);
  z-index: 3;
}

.left {
  transform: translateX(-350px) translateZ(-200px) scale(0.9);
  z-index: 2;
}

.right {
  transform: translateX(350px) translateZ(-200px) scale(0.9);
  z-index: 2;
}
  .hero {
      background: url('../img/mainshop.jpg') center/cover no-repeat;
      height: 75vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
    }
    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 700px;
      padding: 20px;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 800;
      margin-bottom: 20px;
    }
    .hero p {
      font-size: 1.25rem;
      margin-bottom: 30px;
    }
    .hero-btn {
      background: #e50914;
      color: white;
      padding: 12px 30px;
      border-radius: 50px;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .hero-btn:hover {
      background: #b00710;
    }
</style>
<body class="bg-gray-100 text-black <?php echo $showFadeIn ? '' : 'fade-in'; ?>">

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
<div class="">
<!-- Shop Picture -->
<section class="hero">
  <div class="hero-content">
    <h1>Your Next Ride Awaits</h1>
    <p>From motorcycles to bicycles and e-bikes — Starbike has the perfect ride for every journey.</p>
    <a href="../customer/8.shop.php" class="hero-btn">Explore Now</a>
  </div>
</section>

<div class="cardground3">
  <div class="carousel-container4">
    <div class="carousel-track4">
      <a href="./customer/1.motoraccessories.php" class="card4">
        <img src="../img/design1.jpg">
        <div class="overlay4">Motorcycles</div>
      </a>
      <a href="./customer/1.motoraccessories.php" class="card4">
        <img src="../img/design2.jpg">
        <div class="overlay4">Helmets</div>
      </a>
      <a href="./customer/1.motoraccessories.php" class="card4">
        <img src="../img/design3.jpg">
        <div class="overlay4">Top Box</div>
      </a>
      <a href="./customer/3.bikeunits.php" class="card4">
        <img src="../img/design4.jpg">
        <div class="overlay4">Bicycle</div>
      </a>
      <a href="./customer/7.ebikeunits.php" class="card4">
        <img src="../img/design5.jpg">
        <div class="overlay4">E-Bike</div>
      </a>
    </div>
  </div>
</div>
<!-- -  --  -- IMG 1  --  --  --  --  - -->

 <section class="star-section">
    <div class="star-text">
      <h1>Motorcycle</h1>
      <p>Sometimes you find yourself in the middle of nowhere. And sometimes, in the middle of nowhere, you find yourself</p>
      <a href="../customer/2.motorunits.php" class="star-button">RIDE WITH US <span>↗</span></a>
    </div>
    <div class="star-image">
      <img src="../img/main1.jpg"/>
    </div>
  </section>
  

<!-- -  --  --  IMG 2 --  --  --  --  - -->
 <div class="section2">
    <div class="section-image2">
      <img src="../img/main2.jpg" alt="Electric Motorcycle">
    </div>
    <div class="section-content2">
      <h2>Bicycle</h2>
      <p>
        Push beyond your limits. Every pedal forward is one less excuse. Believe, breathe, and ride toward the greatness inside you.
      </p>
      <button class="btn" onclick="document.location='../customer/3.bikeunits.php'">EXPLORE BICYCLE <span>&rarr;</span></button>
    </div>
  </div>

<!-- -  --  -- IMG 3 --  --  --  --  - -->

<section class="star-section">
    <div class="star-text">
      <h1>E-bike</h1>
      <p>Charge up, ride out, and leave nothing behind but tire tracks and a lighter carbon footprint. That’s the e-bike life.</p>
      <a href="../customer/7.ebikeunits.php" class="star-button">EXPLORE E-BIKE<span>↗</span></a>
    </div>
    <div class="star-image">
      <img src="../img/main3.jpg"/>
    </div>
  </section>

<!-- -  --  --  --  --  --  --  - -->
  <section class="why-starbike">
  <div class="container" id="about">
    <h2>Why Starbike?</h2>
    <p class="subtitle">From our competitive pricing, unbeatable deals, and unmatched customer service – all are available to serve you!</p>
    
    <div class="features">
      <div class="feature">
        <div class="icon"><i class="fas fa-check-circle"></i></div>
        <h3>Trusted & Reliable</h3>
        <p>Dealer of major motorcycle brands<br>for more than 20 years.</p>
      </div>
      
      <div class="divider"></div>

      <div class="feature">
        <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
        <h3>Best Deals For You</h3>
        <p>Top-notch motorcycles at unbeatable<br>prices.</p>
      </div>
      
      <div class="divider"></div>

      <div class="feature">
        <div class="icon"><i class="fas fa-hand-holding-heart"></i></div>
        <h3>Excellent Service</h3>
        <p>Customer care that goes the extra<br>mile.</p>
      </div>
    </div>
  </div>
</section>
<!-- -  --  --  --  --  --  --  - -->
<div class="cardground2">
  <div class="carousel-container">
    <div class="carousel-track">
      
      <a href="../customer/2.motorunits.php" class="card"><img src="../img/logo1.png" alt="Kawasaki"></a>
      <a href="../customer/2.motorunits.php" class="card"><img src="../img/logo2.png" alt="Honda"></a>
      <a href="../customer/2.motorunits.php" class="card"><img src="../img/logo3.png" alt="Yamaha"></a>
      <a href="../customer/2.motorunits.php" class="card"><img src="../img/logo4.png" alt="Suzuki"></a>
      <a href="../customer/2.motorunits.php" class="card"><img src="../img/logo5.png" alt="Kawasaki"></a>
      <a href="../customer/2.motorunits.php" class="card"><img src="../img/logo6.png" alt="Honda"></a>
      
    </div>
  </div>
</div>


<section id="testimonials" 
  class="py-20 bg-gradient-to-br from-white-100 via-white-200 to-gray-100 rounded-xl shadow-inner mt-8 mx-auto container px-6 relative overflow-hidden">

  <!-- Decorative pattern shapes -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute top-10 left-10 w-40 h-40 bg-blue-200 rounded-full blur-3xl opacity-30"></div>
    <div class="absolute bottom-10 right-10 w-56 h-56 bg-purple-200 rounded-full blur-3xl opacity-30"></div>
  </div>

  <div class="relative z-10">
    <h2 class="text-4xl md:text-5xl font-bold text-center mb-16 text-gray-800">
      What Our Riders Say
    </h2>

    <div class="relative perspective-1000 max-w-6xl mx-auto h-[24rem] flex items-center justify-center">
      <div id="testimonial-stage" class="relative w-full h-full transform-style-preserve-3d flex items-center justify-center gap-8">

        <div class="testimonial-card center w-[36rem] bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
  <p class="text-lg md:text-xl leading-relaxed text-gray-700">"My Starbike Voyager Cruiser is simply incredible..."</p>
  <div class="flex items-center mt-6">
    <img src="https://placehold.co/70x70/B0BEC5/FFFFFF?text=JD" class="w-16 h-16 rounded-full mr-5 object-cover">
    <div>
      <p class="font-semibold text-lg text-gray-900">John D.</p>
      <p class="text-base text-gray-500">Avid Rider</p>
    </div>
  </div>
</div>

<div class="testimonial-card left w-[36rem] bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
  <p class="text-lg md:text-xl leading-relaxed text-gray-700">"The Velocity Sport transformed my track days..."</p>
  <div class="flex items-center mt-6">
    <img src="https://placehold.co/70x70/9FA8DA/FFFFFF?text=AM" class="w-16 h-16 rounded-full mr-5 object-cover">
    <div>
      <p class="font-semibold text-lg text-gray-900">Alice M.</p>
      <p class="text-base text-gray-500">Professional Racer</p>
    </div>
  </div>
</div>

<div class="testimonial-card right w-[36rem] bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
  <p class="text-lg md:text-xl leading-relaxed text-gray-700">"Starbike’s touring model made my cross-country trip unforgettable..."</p>
  <div class="flex items-center mt-6">
    <img src="https://placehold.co/70x70/FFB74D/FFFFFF?text=MK" class="w-16 h-16 rounded-full mr-5 object-cover">
    <div>
      <p class="font-semibold text-lg text-gray-900">Mike K.</p>
      <p class="text-base text-gray-500">Touring Enthusiast</p>
    </div>
  </div>
</div>

<!-- NEW TESTIMONIALS -->
<div class="testimonial-card w-[36rem] bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
  <p class="text-lg md:text-xl leading-relaxed text-gray-700">"I’ve never had such smooth rides — the comfort and speed are unmatched."</p>
  <div class="flex items-center mt-6">
    <img src="https://placehold.co/70x70/81C784/FFFFFF?text=SR" class="w-16 h-16 rounded-full mr-5 object-cover">
    <div>
      <p class="font-semibold text-lg text-gray-900">Sarah R.</p>
      <p class="text-base text-gray-500">Daily Commuter</p>
    </div>
  </div>
</div>

<div class="testimonial-card w-[36rem] bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
  <p class="text-lg md:text-xl leading-relaxed text-gray-700">"The staff at Starbike helped me choose the perfect ride — excellent service!"</p>
  <div class="flex items-center mt-6">
    <img src="https://placehold.co/70x70/4DD0E1/FFFFFF?text=KT" class="w-16 h-16 rounded-full mr-5 object-cover">
    <div>
      <p class="font-semibold text-lg text-gray-900">Kevin T.</p>
      <p class="text-base text-gray-500">First-time Buyer</p>
    </div>
  </div>
</div>

<div class="testimonial-card w-[36rem] bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
  <p class="text-lg md:text-xl leading-relaxed text-gray-700">"Starbike's e-bike selection is fantastic — eco-friendly and fun to ride!"</p>
  <div class="flex items-center mt-6">
    <img src="https://placehold.co/70x70/F48FB1/FFFFFF?text=LM" class="w-16 h-16 rounded-full mr-5 object-cover">
    <div>
      <p class="font-semibold text-lg text-gray-900">Laura M.</p>
      <p class="text-base text-gray-500">Eco Commuter</p>
    </div>
  </div>
</div>

      </div>
    </div>
  </div>
</section>


    <!-- Footer Section -->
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
  const testimonialCards = document.querySelectorAll(".testimonial-card");
  let currentIndex = 0;

  // Initial positioning
  function updatePositions() {
    testimonialCards.forEach((card, i) => {
      card.classList.remove("center", "left", "right");
      let offset = (i - currentIndex + testimonialCards.length) % testimonialCards.length;

      if (offset === 0) {
        card.classList.add("center");
      } else if (offset === 1 || (offset === -(testimonialCards.length - 1))) {
        card.classList.add("right");
      } else if (offset === testimonialCards.length - 1 || offset === -1) {
        card.classList.add("left");
      } else {
        card.style.display = "none"; // hide other cards
      }
    });
  }

  function testimonialSwitch(direction) {
    if (direction === "left") {
      currentIndex = (currentIndex - 1 + testimonialCards.length) % testimonialCards.length;
    } else if (direction === "right") {
      currentIndex = (currentIndex + 1) % testimonialCards.length;
    }
    testimonialCards.forEach(card => card.style.display = "block"); // reset visibility
    updatePositions();
  }

  testimonialCards.forEach(card => {
    card.addEventListener("click", () => {
      if (card.classList.contains("left")) {
        testimonialSwitch("left");
      } else if (card.classList.contains("right")) {
        testimonialSwitch("right");
      }
    });
  });

  // Initialize positions
  updatePositions();
</script>

<script>
  const track4 = document.querySelector('.carousel-track4');
  const prevBtn4 = document.querySelector('.prev4');
  const nextBtn4 = document.querySelector('.next4');

  let position4 = 0;
  const cardWidth4 = document.querySelector('.card4').getBoundingClientRect().width + 15; // card + gap
  const visibleCards4 = 4;
  const totalCards4 = document.querySelectorAll('.card4').length;
  const maxPosition4 = -(cardWidth4 * (totalCards4 - visibleCards4));

  nextBtn4.addEventListener('click', () => {
    if (position4 > maxPosition4) {
      position4 -= cardWidth4;
      track4.style.transform = `translateX(${position4}px)`;
    }
  });

  prevBtn4.addEventListener('click', () => {
    if (position4 < 0) {
      position4 += cardWidth4;
      track4.style.transform = `translateX(${position4}px)`;
    }
  });
</script>


  <script>
    // Extract query string value
    function getQueryParam(key) {
      const urlParams = new URLSearchParams(window.location.search);
      return urlParams.get(key);
    }

    window.addEventListener('load', () => {
      const targetId = getQueryParam('scroll');
      if (targetId) {
        const targetEl = document.getElementById(targetId);
        if (targetEl) {
          // Add slight delay to allow full page render (optional)
          setTimeout(() => {
            targetEl.scrollIntoView({ behavior: 'smooth' });
          }, 100);
        }
      }
    });
  </script>

<?php if ($showFadeIn): ?>
<script>
document.addEventListener("DOMContentLoaded", () => {
    document.body.classList.add("fade-in");
});
</script>
<?php endif; ?>
  
</body>
</html>