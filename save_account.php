<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "login_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$account_no = $_POST['account_no'];
$full_name = $_POST['full_name'];
$customer_id = $_POST['customer_id'];
$gmail = $_POST['gmail'];
$phone = $_POST['phone'];
$created_at = $_POST['created_at'];

$sql = "INSERT INTO accounts (account_no, full_name, customer_id, gmail, phone, created_at)
        VALUES ('$account_no', '$full_name', '$customer_id', '$gmail', '$phone', STR_TO_DATE('$created_at','%d-%m-%Y'))";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Account Added Successfully!</h2>";
    echo "<a href='dashboard.php'>Add Another Account</a>";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>