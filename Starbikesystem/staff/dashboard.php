<?php
include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/auth.php";


$result = $conn->query("SELECT * FROM ledger ORDER BY created_at DESC");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'staff') {
    // Not logged in or not staff role
    header("Location: ../login.php");
    exit();
}

$loggedIn = true;  // since user is logged in and staff
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Dashboard - staff</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="../image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      display: flex;
    }

    /* Sidebar */
    /* Sidebar */
.sidebar {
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

.sidebar .logo-container {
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
  </style>
</head>
<body>

 <!-- Sidebar -->
<aside class="sidebar">
  <!-- Logo + Title -->
  <div class="logo-container flex items-center justify-center space-x-3 px-4">
    <a href="staff.php" class="flex items-center space-x-3">
      <img src="../img/starbike.png" alt="Starbike Logo" class="w-12 h-12">
      <span class="text-xl font-bold text-black">Staff Dashboard</span>
    </a>
  </div>

  <!-- Menu Links -->
  <nav class="menu mt-6 flex-1">
    <a href="#" class="menu-link">Dashboard</a>
    <a href="#" class="menu-link">Messages</a>
    <a href="logs.php" class="menu-link">Logs</a>
    <a href="ledger.php" class="menu-link">Ledger</a>
    <a href="#" class="menu-link">Reports</a>
    <a href="#" class="menu-link">Settings</a>
  </nav>

  <!-- Logout fixed bottom -->
  <div class="p-4">
    <?php if (isset($_SESSION['user'])): ?>
      <a href="../auth/logout.php" class="w-full block text-center bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition">
        Logout
      </a>
    <?php else: ?>
      <a href="login.php" class="menu-link">Login</a>
      <a href="register.php" class="menu-link">Register</a>
      <a href="main.php#about" class="menu-link">About</a>
    <?php endif; ?>
  </div>
</aside>

  <!-- Main Content -->
  <main>
    
  </main>

</body>
</html>