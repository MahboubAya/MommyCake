<?php
session_start();
$conn = new mysqli("localhost", "root", "123456789", "bd_mommy_cake");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $reset_code = strtoupper(trim($_POST['reset_code']));
    $new_pass = trim($_POST['new_pass']);
    $confirm_pass = trim($_POST['confirm_pass']);

    if (empty($email) || empty($reset_code) || empty($new_pass) || empty($confirm_pass)) {
        $message = "All fields are required.";
    } elseif ($new_pass !== $confirm_pass) {
        $message = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND reset_code = ?");
        $stmt->bind_param("ss", $email, $reset_code);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (strtotime($user['code_expiry']) < time()) {
                $message = "The verification code has expired. Please request a new one.";
            } else {
                $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET pass = ?, reset_code = NULL, code_expiry = NULL WHERE email = ?");
                $update->bind_param("ss", $hashed, $email);
                $update->execute();

                $message = "Password successfully updated. You can now <a href='cakeform.php' style='color:green;'>log in</a>.";
            }
        } else {
            $message = "Invalid verification code or email.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <style>
    body {
       background-image: url("photo6.jpg");
      background-position: center;
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      max-width: 400px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      width: 100%;
    }
    input, button {
      width: 100%;
      margin: 10px 0;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      background: #c7892c;
      color: white;
      border: none;
      font-weight: bold;
      cursor: pointer;
    }
    .message {
      color: red;
      margin-bottom: 10px;
      text-align: center;
    }
    .message a {
      color: green;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Reset your password</h2>
    <?php if ($message): ?><div class="message"><?= $message ?></div><?php endif; ?>
    <form method="POST" action="">
      <input type="hidden" name="email" value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">

      <label>Verification Code</label>
      <input type="text" name="reset_code" placeholder="Enter the code" required>

      <label>New Password</label>
      <input type="password" name="new_pass" placeholder="New password" required>

      <label>Confirm Password</label>
      <input type="password" name="confirm_pass" placeholder="Confirm password" required>

      <button type="submit">Reset Password</button>
    </form>
  </div>
</body>
</html>
