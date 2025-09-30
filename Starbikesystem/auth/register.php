<?php
session_start();
include __DIR__ . "/../config/db.php";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Email already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = "user"; // ✅ Always force role as user

            $insertStmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $insertStmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

            if ($insertStmt->execute()) {
                // ✅ Redirect to login page automatically
                header("Location: ../index.php?registered=success");
                exit();
            } else {
                $errors[] = "Something went wrong. Please try again.";
            }
            $insertStmt->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Starbike Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="./image/x-icon" href="../img/starbike.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/stardesign.css">
  <link rel="stylesheet" href="../css/registerform.css">
  <script src="https://cdn.tailwindcss.com"></script>
   <style>
    body {
      background: #f9fafb;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .form-container {
  position: absolute;
  top: 54%;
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
    .form-title {
      font-size: 1.875rem; /* text-3xl */
      font-weight: 700;
      margin-bottom: 1.5rem;
      text-align: center;
      color: #111827;
    }
    .input-field {
      width: 100%;
      padding: 0.625rem 1rem; /* py-2.5 px-4 */
      border: 1.5px solid #d1d5db;
      border-radius: 0.375rem; /* rounded-md */
      font-size: 1rem;
      color: #374151;
      transition: border-color 0.3s;
    }
    .input-field:focus {
      outline: none;
      border-color: #2563eb; /* blue-600 */
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3);
    }
    textarea.input-field {
      min-height: 96px;
      resize: vertical;
    }
    button.submit-btn {
      width: 100%;
      padding: 0.75rem;
      background-color: #2563eb;
      color: white;
      font-weight: 600;
      border-radius: 0.375rem;
      transition: background-color 0.3s;
    }
    button.submit-btn:hover {
      background-color: #1d4ed8;
    }
    .error-box {
      background-color: #fee2e2; /* red-100 */
      border: 1px solid #fca5a5; /* red-300 */
      color: #b91c1c; /* red-700 */
      padding: 1rem;
      border-radius: 0.375rem;
      margin-bottom: 1rem;
      font-weight: 600;
    }
    .success-box {
      background-color: #d1fae5; /* green-100 */
      border: 1px solid #6ee7b7; /* green-300 */
      color: #047857; /* green-700 */
      padding: 1rem;
      border-radius: 0.375rem;
      margin-bottom: 1rem;
      font-weight: 600;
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
<body class="bg-gray-100 text-black">

  <!-- Topbar -->
  <header class="topbar">

    <!-- Menus dropdown -->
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
        <button class="dropdown-btn">E-BIKE<i class="fas fa-caret-down ml-1"></i></button>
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
        <a href="../index.php">Login</a>
        <a href="#">Register</a>
      </div>
    </div>
  </div>

    <!-- Logo -->
    <div class="logo-container">
      <a href="../index.php">
        <img src="../img/starbike.png" alt="Starbike Logo" class="logo-img">
      </a>
    </div>

  </header>

  <!-- Main Content -->
 <main class="form-container">
    <h1 class="form-title">Create Your Account</h1>

     <?php if (!empty($errors)): ?>
      <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <div>
        <input type="text" name="username" placeholder="Username" class="w-full border rounded p-2" required>
      </div>

      <div>

        <input type="email" name="email" placeholder="Email" class="w-full border rounded p-2" required>
      </div>

      <div>
        <input type="password" name="password" placeholder="Password" class="w-full border rounded p-2" required>
      </div>

      <div>
        <input type="password" name="confirm_password" placeholder="Confirm Password" class="w-full border rounded p-2" required>
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700 transition">
        Register
      </button>
    </form>

    <p class="mt-4 text-center text-sm">
      Already have an account?
      <a href="../index.php" class="text-blue-600 hover:underline">Login</a>
    </p>
  </div>
  </main>

<script>
  function notLoggedIn() {
    alert("Please log in first to access this feature.");
    return false;
  }
</script>
</body>
</html>