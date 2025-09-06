<?php
// (Optional while debugging)
// error_reporting(E_ALL); ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "login_system");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (!empty($_POST['username']) && !empty($_POST['password'])) {
  $user = trim($_POST['username']);
  $pass = trim($_POST['password']);

  // Prepared statement to avoid SQL injection
  $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
  $stmt->bind_param("ss", $user, $pass);

  if ($stmt->execute()) {
    echo "<div class='login-box' style='margin:auto; font-family:Arial'>";
    echo "<h2>✅ Registered Successfully</h2>";
    echo "<p class='note'>You can now log in.</p>";
    echo "<p><a href='login.html'>Go to Login</a></p>";
    echo "</div>";
  } else {
    // Likely a duplicate or DB error
    echo "<div class='login-box' style='margin:auto; font-family:Arial'>";
    echo "<h2>❌ Could not save</h2>";
    echo "<p class='error'>Error: " . htmlspecialchars($conn->error) . "</p>";
    echo "<p><a href='index.html'>Back</a></p>";
    echo "</div>";
  }
  $stmt->close();
} else {
  echo "<div class='login-box' style='margin:auto; font-family:Arial'>";
  echo "<h2>⚠ Fill all fields</h2>";
  echo "<p><a href='index.html'>Back</a></p>";
  echo "</div>";
}

$conn->close();