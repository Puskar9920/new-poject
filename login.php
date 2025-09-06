<?php
// error_reporting(E_ALL); ini_set('display_errors', 1);
session_start();

$conn = new mysqli("localhost", "root", "", "login_system");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$user = isset($_POST['username']) ? trim($_POST['username']) : '';
$pass = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($user === '' || $pass === '') {
  echo "<div class='login-box' style='margin:auto; font-family:Arial'>";
  echo "<h2>⚠ Please fill all fields</h2>";
  echo "<p><a href='login.html'>Back</a></p>";
  echo "</div>";
  exit;
}

// Use prepared statement to fetch user
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND password = ? LIMIT 1");
$stmt->bind_param("ss", $user, $pass);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
  $_SESSION['username'] = $user;  // keep the user logged in
  header("Location: dashboard.php"); // redirect — do not echo before this!
  exit;
} else {
  echo "<div class='login-box' style='margin:auto; font-family:Arial'>";
  echo "<h2>❌ Invalid Username or Password</h2>";
  echo "<p><a href='login.html'>Try Again</a></p>";
  echo "</div>";
}

$stmt->close();
$conn->close();