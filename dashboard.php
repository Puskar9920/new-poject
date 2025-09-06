<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

// Auto-generate account number like Excel (random + R at end)
$account_no = rand(100000000000, 999999999999) . "R";
$today = date("d-m-Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Account</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #6dd5fa, #2980b9);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .form-box {
      background: white;
      padding: 20px;
      border-radius: 10px;
      width: 350px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
    .form-box h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .form-box label {
      display: block;
      margin: 8px 0 5px;
      font-weight: bold;
    }
    .form-box input {
      width: 100%;
      padding: 8px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .btn {
      width: 100%;
      padding: 10px;
      border: none;
      background: #2980b9;
      color: white;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn:hover {
      background: #1c5980;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Account Open Form</h2>
    <form action="save_account.php" method="POST">
      <label>Account No</label>
      <input type="text" name="account_no" value="<?php echo $account_no; ?>" readonly>

      <label>Name</label>
      <input type="text" name="full_name" required>

      <label>Customer ID</label>
      <input type="text" name="customer_id" required>

      <label>Gmail ID</label>
      <input type="email" name="gmail" required>

      <label>Phone No</label>
      <input type="tel" name="phone" value="91" pattern="91[0-9]{10}" maxlength="12" required placeholder="91XXXXXXXXXX">
      <label>Today Date</label>
      <input type="text" name="created_at" value="<?php echo $today; ?>" readonly>

      <button type="submit" class="btn">Add Account</button>
    </form>

    <form action="logout.php" method="POST" style="margin-top:10px;">
      <button type="submit" class="btn" style="background:red;">Logout</button>
    </form>
  </div>
</body>
</html>