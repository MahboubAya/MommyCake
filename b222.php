<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Mommy Cake</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      font-family: sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #ffb6c1;
      color: white;
      padding: 1rem;
      text-align: center;
    }

    nav {
      background-color: #ff69b4;
      padding: 1rem;
      display: flex;
      justify-content: center;
      gap: 1rem;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    main {
      padding: 2rem;
      text-align: center;
    }

    .btn {
      display: inline-block;
      margin-top: 1rem;
      padding: 0.5rem 1rem;
      background-color: #ff69b4;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }

    .btn:hover {
      background-color: #ff1493;
    }
  </style>

  <!-- Script de connexion -->
  <script>
    const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
  </script>
</head>
<body>

<header>
  <h1>Bienvenue sur Mommy Cake</h1>
</header>

<nav>
  <a href="index.php">Accueil</a>
  <a href="recettes.php" class="private-link">Recettes</a>
  <a href="profile.php" class="private-link">Mon profil</a>
  <?php if (isset($_SESSION['user_id'])): ?>
    <a href="logout.php">Déconnexion</a>
  <?php else: ?>
    <a href="login.php">Connexion</a>
  <?php endif; ?>
</nav>

<main>
  <h2>Découvrez des recettes savoureuses et familiales !</h2>
  <p>Parcourez notre sélection de gâteaux traditionnels, sans cuisson, mug cakes, et plus encore.</p>
  <a href="recettes.php" class="btn private-link">Voir les recettes</a>
</main>

<!-- JS qui bloque les liens protégés pour les visiteurs non connectés -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".private-link").forEach(link => {
      link.addEventListener("click", function (e) {
        if (!isLoggedIn) {
          e.preventDefault();
          alert("Vous devez vous connecter pour accéder à cette page.");
          window.location.href = "cakeform.php";
        }
      });
    });
  });
</script>

</body>
</html>
