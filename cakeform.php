<?php
session_start();

// Default role to visitor if not logged in
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'visitor';
}

// Database connection
$conn = new mysqli("localhost", "root", "123456789", "bd_mommy_cake");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Auto login from cookie
if (isset($_COOKIE['user_nom']) && !isset($_SESSION['user'])) {
    $_SESSION['user'] = $_COOKIE['user_nom'];
    $_SESSION['role'] = $_COOKIE['user_role'] ?? 'visitor';
    header("Location: mommyCake.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $formType = $_POST['hidden'];

    // SIGN UP
    if ($formType === "signup") {
        $user_nom = $_POST['user_nom'];
        $email = $_POST['email'];
        $pass = $_POST['pass'];
        $confirm_pass = $_POST['confirm_pass'];
        $selected_role_name = $_POST['role'];

        if ($pass !== $confirm_pass) {
            $message = "Passwords do not match!";
        } else {
            // Get role ID
            $stmt = $conn->prepare("SELECT id_role FROM roles WHERE role_nom = ?");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("s", $selected_role_name);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $role_row = $result->fetch_assoc();
                $role_id = $role_row['id_role'];

                // Insert new user
                $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (user_nom, email, pass, id_role) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", $user_nom, $email, $hashed_pass, $role_id);

                if ($stmt->execute()) {
                    $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                } else {
                    $message = "Erreur lors de l'inscription : " . $stmt->error;
                }
            } else {
                $message = "Rôle invalide.";
            }
        }
    }

    // LOGIN
    elseif ($formType === "login") {
        $user_nom = $_POST['user_nom'];
        $pass = $_POST['pass'];

        $stmt = $conn->prepare("SELECT users.*, roles.role_nom 
                                FROM users 
                                JOIN roles ON users.id_role = roles.id_role 
                                WHERE user_nom = ?");
        $stmt->bind_param("s", $user_nom);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Vérifie le mot de passe avec password_verify
            if (password_verify($pass, $user['pass'])) {

                // Stocke les données utilisateur dans la session
                $_SESSION['user'] = $user;               // Toutes les infos (dont id_role)
                $_SESSION['role'] = $user['role_nom'];   // Nom du rôle (ex : admin, writer, user)
                $_SESSION['id_role'] = $user['id_role']; // ID du rôle (ex : 1, 2, 3...)

                // Si "Se souvenir de moi" est coché, crée les cookies
                if (isset($_POST['remember_me'])) {
                    setcookie("user_nom", $user_nom, time() + (86400 * 30), "/", "", isset($_SERVER['HTTPS']), true);
                    setcookie("user_role", $user['role_nom'], time() + (86400 * 30), "/", "", isset($_SERVER['HTTPS']), true);
                }

                // Redirection selon rôle
                if ($_SESSION['role'] === 'admin') {
                    header("Location: adminSpace.php");
                } else {
                    header("Location: mommyCake.php");
                }
                exit();
            } else {
                $message = "Mot de passe incorrect.";
            }
        } else {
            $message = "Utilisateur non trouvé.";
        }
    }

    // FORGOT PASSWORD
    elseif ($formType === "forgot_password") {
        $email = trim($_POST['email']);

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $reset_code = strtoupper(bin2hex(random_bytes(3)));
            $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

            $stmt = $conn->prepare("UPDATE users SET reset_code = ?, code_expiry = ? WHERE email = ?");
            $stmt->bind_param("sss", $reset_code, $expiry, $email);
            $stmt->execute();

            $to = $email;
            $subject = "Your MommyCake Reset Code";
            $msg = "Hi!\n\nTo reset your password, use this code:\n\n$reset_code\n\nThis code will expire in 10 minutes.\n\nMommyCake Team ❤️";
            $headers = "From: mommycake@yourdomain.com";

            if (mail($to, $subject, $msg, $headers)) {
                header("Location: reset_password.php?email=" . urlencode($email));
                exit();
            } else {
                $message = "Échec de l'envoi de l'e-mail.";
            }
        } else {
            $message = "Email non trouvé.";
        }
    }
}

?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Formulaire</title>
  <script src="https://kit.fontawesome.com/08ca69cc12.js" crossorigin="anonymous"></script>
  <style>
    * { font-family: 'Lucida Sans', Geneva, Verdana, sans-serif; box-sizing: border-box; }
    body {
      margin: 0;
      background-color: #d8d7b8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-image: url("photo6.jpg");
      background-position: center;
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }
    .modal-content {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 90%;
      max-width: 400px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
      display: flex;
      flex-direction: column;
      background-color: rgba(240, 240, 240, 0.8);
    }
    .form-content { display: none; flex-direction: column; }
    .form-content.active { display: flex; }
    h2 { text-align: center; margin-bottom: 20px; }
    input {
      padding: 10px;
      margin: 8px 0;
      border-radius: 25px;
      border: 1px solid #999;
    }
    button {
      margin-top: 15px;
      padding: 10px;
      border: 0.2px solid black;
      border-radius: 25px;
      background-color: #c7892c;
      font-weight: bold;
      cursor: pointer;
    }
    button:hover { background-color: #d5a942; }
    p { text-align: center; margin-top: 10px; }
    a { color: #b86d0b; text-decoration: none; }
    a:hover { text-decoration: underline; }
    .message {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }


  </style>
</head>
<body>

<div class="modal-content">
  <?php if ($message): ?>
    <div class="message"><?= $message ?></div>
  <?php endif; ?>

  <!-- LOGIN FORM -->
  <form id="loginForm" class="form-content active" method="POST" action="">
    <h2>Login</h2>
    <input type="hidden" name="hidden" value="login">

    <label>Username</label>
    <input type="text" name="user_nom" placeholder="Enter your username" required>

    <label>Password</label>
    <input type="password" name="pass" placeholder="Enter your password" required>

     <label><input type="checkbox" name="remember_me"> Se souvenir de moi</label>

    <a href="#" onclick="switchForm('forgot')">Forgot your password?</a>

    <button type="submit">Login</button>

    <p>New here? <a href="#" onclick="switchForm('signup')">Sign up</a></p>
  </form>

  <!-- SIGN UP FORM -->
  <form id="signupForm" class="form-content" method="post" action="">
    <h2>Sign Up</h2>
    <input type="hidden" name="hidden" value="signup">

    <label>Username</label>
    <input type="text" name="user_nom" placeholder="Enter a username" required>

    <label>Email</label>
    <input type="email" name="email" placeholder="Enter your email" required>

    <label>Password</label>
    <input type="password" name="pass" placeholder="Enter a password" required>

    <label>Confirm Password</label>
    <input type="password" name="confirm_pass" placeholder="Confirm your password" required>

     <div class="roles">
      <label><input type="radio" name="role" value="auteur" required> auteur</label>
      <label><input type="radio" name="role" value="user"> User</label>
    </div>

    <button type="submit">Sign Up</button>

    <p>Already have an account? <a href="#" onclick="switchForm('login')">Login</a></p>
  </form>

<!-- forget password form  -->
<form id="forgotForm" class="form-content" method="post" action="">
  <h2>Mot de passe oublié</h2>
  <input type="hidden" name="hidden" value="forgot_password">

  <label>Email</label>
  <input type="email" name="email" placeholder="Entrez votre email" required>

  <button type="submit">Envoyer le code</button>

  <p>Vous vous souvenez ? <a href="#" onclick="switchForm('login')">Connexion</a></p>
</form>


 

<script>
function switchForm(form) {
  document.getElementById("loginForm").classList.remove("active");
  document.getElementById("signupForm").classList.remove("active");
  document.getElementById("forgotForm").classList.remove("active");
  
  if (form === "login") {
    document.getElementById("loginForm").classList.add("active");
  } else if (form === "signup") {
    document.getElementById("signupForm").classList.add("active");
  } else if (form === "forgot") {
    document.getElementById("forgotForm").classList.add("active");
  }
}
</script>

</body>
</html>