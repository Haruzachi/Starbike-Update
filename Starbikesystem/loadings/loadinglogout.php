<?php
// Start a session if needed
session_start();

// OPTIONAL: Only show loader once per session
if (isset($_SESSION['seen_loader'])) {
    header("Location: login.php");
    exit;
}
$_SESSION['seen_loader'] = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <title>Loading....</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      height: 100vh;
      background: radial-gradient(ellipse at center, #0a0a0a 0%, #000000 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .loader-container {
      position: relative;
      width: 100px;
      height: 100px;
      text-align: center;
      opacity: 1;
      transition: opacity 1s ease;
    }

    .loader-container.fade-out {
      opacity: 0;
    }

    /* Shooting star image */
    .shooting-star {
      position: absolute;
      top: 0;
      left: 0;
      width: 24px; /* adjust size as needed */
      height: auto;
      animation: shoot 1.5s infinite ease-in-out;
    }

    @keyframes shoot {
      0% {
        transform: translate(0, 0) scale(1);
        opacity: 1;
      }
      100% {
        transform: translate(150px, 150px) scale(0.5);
        opacity: 0;
      }
    }

    .loading-text {
      margin-top: 100px;
      color: white;
      font-size: 1.2em;
      letter-spacing: 2px;
      animation: blink 1.2s infinite;
    }

    @keyframes blink {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.3; }
    }
  </style>
</head>
<body>
  <div class="loader-container" id="loader">
    <img src="../img/starbike.png" alt="Shooting Star" class="shooting-star">
    <p class="loading-text">Loading...</p>
  </div>

  <script>
    // After 5 seconds, fade out, then redirect
    setTimeout(() => {
      const loader = document.getElementById("loader");
      loader.classList.add("fade-out");

      // Wait for the fade-out to finish (1s) then redirect
      setTimeout(() => {
        window.location.href = "../index.php";
      }, 1000);
    }, 2000);
  </script>
</body>
</html>