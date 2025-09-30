<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../config/auth.php"; // <-- Added authentication

$result = $conn->query("SELECT username, email, role, temp_password, created_at FROM users ORDER BY created_at DESC");

if ($result->num_rows > 0) {
    echo "<table class='orders-table'>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Temp Password</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".htmlspecialchars($row['username'])."</td>
                <td>".htmlspecialchars($row['email'])."</td>
                <td>".htmlspecialchars($row['role'])."</td>
                <td>".htmlspecialchars($row['temp_password'])."</td>
                <td>".$row['created_at']."</td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p class='no-orders'>No users found.</p>";
}
?>