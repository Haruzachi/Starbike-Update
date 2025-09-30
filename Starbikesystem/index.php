<?php
include __DIR__ . "/./config/db.php";
include __DIR__ . "/./config/auth.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();

    // If user has already seen the fade, skip it
    $showFadeIn = !isset($_SESSION['fade_shown']);
    $_SESSION['fade_shown'] = true; // Mark it as shown
}

/* =========================================================
   AUTO CREATE ADMIN ACCOUNT IF NOT EXISTS
========================================================= */
$adminEmail = 'admin@gmail.com';
$adminPasswordPlain = '123';

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $adminEmail);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();

    $hashedPassword = password_hash($adminPasswordPlain, PASSWORD_DEFAULT);
    $username = 'admin';

    $insertStmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
    $insertStmt->bind_param("sss", $username, $adminEmail, $hashedPassword);
    $insertStmt->execute();
    $insertStmt->close();
} else {
    $stmt->close();
}

/* =========================================================
   AUTO CREATE STAFF ACCOUNT IF NOT EXISTS
========================================================= */
$staffEmail = 'staff@gmail.com';
$staffPasswordPlain = '123';

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $staffEmail);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();

    $hashedPassword = password_hash($staffPasswordPlain, PASSWORD_DEFAULT);
    $username = 'staff';

    $insertStmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'staff')");
    $insertStmt->bind_param("sss", $username, $staffEmail, $hashedPassword);
    $insertStmt->execute();
    $insertStmt->close();
} else {
    $stmt->close();
}

/* =========================================================
   LOGIN HANDLER
========================================================= */
$errors = [];
$success = "";

// ✅ Show success message if redirected from register.php
if (isset($_GET['register']) && $_GET['register'] === 'success') {
    $success = "Registration successful! You can now log in.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $username, $hashedPassword, $role);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                // ✅ Store session
                $_SESSION['user'] = [
                    'id' => $id,
                    'username' => $username,
                    'email' => $email,
                    'role' => $role
                ];

                // ✅ Redirect by role
                if ($role === 'admin') {
                    header("Location: ./loadings/loadingadmin.php");
                } elseif ($role === 'staff') {
                    header("Location: ./loadings/loadingstaff.php");
                } else {
                    header("Location: ./loadings/loadinguser.php");
                }
                exit;
            } else {
                $errors[] = "Invalid password.";
            }
        } else {
            $errors[] = "No account found with that email.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="./img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="./css/stardesign.css">
  <link rel="stylesheet" href="./css/loginform.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #ffffff;
      opacity: 0;
      transition: opacity 3s ease;
    }

    body.fade-in {
      opacity: 1;
    }

    .content {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
    }

    h1 {
      font-size: 3em;
      color: #333;
    }

    a[onclick*="notLoggedIn"] {
      pointer-events: auto;
      color: gray;
      cursor: not-allowed;
    }

    .login-box {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 100%;
      max-width: 480px;
      background: white;
      border-radius: 0.5rem;
      padding: 2rem 2.5rem;
      box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
      text-align: center;
    }

    .login-box h2 {
      font-size: 1.875rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      color: #111827;
    }

    .input-field {
      width: 100%;
      padding: 0.625rem 1rem;
      border: 1.5px solid #d1d5db;
      border-radius: 0.375rem;
      font-size: 1rem;
      color: #374151;
      margin-bottom: 1rem;
      transition: border-color 0.3s;
    }

    .input-field:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3);
    }

    button.submit-btn {
      width: 100%;
      padding: 0.75rem;
      background-color: #2563eb;
      color: white;
      font-weight: 600;
      border-radius: 0.375rem;
      transition: background-color 0.3s;
      margin-top: 0.5rem;
    }

    button.submit-btn:hover {
      background-color: #1d4ed8;
    }

    .error-box {
      background-color: #fee2e2;
      border: 1px solid #fca5a5;
      color: #b91c1c;
      padding: 1rem;
      border-radius: 0.375rem;
      margin-bottom: 1rem;
      font-weight: 600;
      text-align: left;
    }

    .success-box {
      background-color: #d1fae5;
      border: 1px solid #6ee7b7;
      color: #047857;
      padding: 1rem;
      border-radius: 0.375rem;
      margin-bottom: 1rem;
      font-weight: 600;
      text-align: left;
      transition: opacity 1s ease;
    }

    .register-link {
      text-align: center;
      margin-top: 1.25rem;
      font-size: 0.9rem;
      color: #374151;
    }

    .register-link a {
      color: #2563eb;
      font-weight: 600;
      text-decoration: underline;
    }

    .register-link a:hover {
      color: #1d4ed8;
    }
  </style>
</head>
<body class="bg-gray-100 text-black <?php echo $showFadeIn ? '' : 'fade-in'; ?>">

<!-- Topbar -->
<header class="topbar">
  <div class="menu-dropdown">
    <div class="dropdown">
      <button class="dropdown-btn">MOTORCYCLE <i class="fas fa-caret-down ml-1"></i></button>
      <div class="dropdown-content">
        <a href="#">-------</a>
        <a href="#">-------</a>
      </div>
    </div>
    <div class="dropdown">
      <button class="dropdown-btn">BICYCLE <i class="fas fa-caret-down ml-1"></i></button>
      <div class="dropdown-content">
        <a href="#">-------</a> 
        <a href="#">-------</a>
      </div>
    </div>
    <div class="dropdown">
      <button class="dropdown-btn">E-BIKE <i class="fas fa-caret-down ml-1"></i></button>
      <div class="dropdown-content">
        <a href="#">-------</a>
        <a href="#">-------</a>
      </div>
    </div>
    <div class="dropdown">
      <button class="dropdown-btn">SHOP <i class="fas fa-caret-down ml-1"></i></button>
      <div class="dropdown-content">
        <a href="#">-------</a>
        <a href="#">-------</a>
      </div>
    </div>
    <div class="dropdown">
      <button class="dropdown-btn">SETTING <i class="fas fa-caret-down ml-1"></i></button>
      <div class="dropdown-content">
        <a href="#">Login</a>
        <a href="./auth/register.php">Register</a>
      </div>
    </div>
  </div>

  <!-- Logo -->
  <div class="logo-container">
    <a href="./index.php">
      <img src="./img/starbike.png" alt="Starbike Logo" class="logo-img">
    </a>
  </div>
</header>

<!-- Main Content -->
<main>
  <div class="login-box">
    <h2>Login</h2>

    <?php if (!empty($errors)): ?>
      <div class="error-box">
        <?php foreach ($errors as $error): ?>
          <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="success-box">
        <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <input type="email" name="email" placeholder="Email" required class="input-field">
      <input type="password" name="password" placeholder="Password" required class="input-field">
      <button type="submit" class="submit-btn">Login</button>
    </form>

    <p class="register-link">
      Don't have an Account? <a href="./auth/register.php">Register Here</a>
    </p>
  </div>
</main>

<script>
  // Add fade-in effect on page load
  document.addEventListener("DOMContentLoaded", () => {
    document.body.classList.add("fade-in");

    // Fade out success message after 4 seconds
    const successBox = document.querySelector('.success-box');
    if (successBox) {
      setTimeout(() => {
        successBox.style.opacity = '0';
        setTimeout(() => successBox.remove(), 1000);
      }, 4000);
    }
  });

  // Alert when user tries to access links without login
  function notLoggedIn() {
    alert("Please log in first to access this feature.");
    return false;
  }
</script>
</body>
</html>