<?php
session_start();

if (!isset($_SESSION['user']['id_user'])) {
    echo "Connectez-vous pour voir vos favoris.";
    exit;
}

$conn = new mysqli("localhost", "root", "123456789", "bd_mommy_cake");
if ($conn->connect_error) {
    die("Erreur de connexion DB: " . $conn->connect_error);
}
// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    setcookie("user_nom", "", time() - 3600, "/");
    header("Location: index.php");
    exit();
}

$id_user = $_SESSION['user']['id_user'];

// Récupérer les recettes favorites
$sql = "SELECT r.id_recipes AS id, r.titre AS name, r.description, r.image AS imageUrl, r.categorie AS category
        FROM recipes r
        JOIN favorites f ON r.id_recipes = f.id_recipes
        WHERE f.id_user = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erreur SQL: " . $conn->error);
}

$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

// Stocker les recettes dans un tableau
$favorites = [];
while ($row = $result->fetch_assoc()) {
    $favorites[] = $row;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Recettes Favorites</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            padding: 20px;
            max-width: 900px;
            margin: auto;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .card-header {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .card-content ul {
            list-style: none;
            padding: 0;
        }
        .card-content li {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .card-content img {
            width: 120px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
        }
        .recipe-info {
            flex: 1;
        }
        .recipe-title {
            font-weight: bold;
            font-size: 18px;
            color: #333;
            text-decoration: none;
        }
        .recipe-description {
            font-size: 14px;
            margin: 5px 0;
        }
        .badge {
            background: #ffb703;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 12px;
        }
        .remove-btn {
            background: none;
            border: none;
            color: red;
            font-size: 20px;
            cursor: pointer;
        }
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #777;
        }
        .btn-explore {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background: #f97316;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
        }
        .navbar {
      width: 99%;
      background-color: #f9cdd5;
      display: flex;
      align-items: center;
      padding: 10px 20px;
      gap: 15px;
      flex-wrap: wrap;
    }
    .navbar img {
      height: 55px;
      margin-right: 10px;
      margin-top: 5px;
    }
    .navbar h2 {
      font-style: italic;
      margin-right: auto;
    }
    .navbar a {
      color: black;
      text-decoration: none;
      padding: 10px 15px;
      display: flex;
      align-items: center;
      transition: background 0.3s;
    }
    .navbar a i {
      margin-right: 6px;
    }
    .navbar a:hover {
      background-color: #d1a4d1;
      border-radius: 5px;
      color: #725c3f;
    }
    button {
      height: 40px;
      padding: 0 15px;
      margin-left: 10px;
      background-color: #fff;
      border: 1px solid #ccc;
      cursor: pointer;
    }
    hr {
      border: none;
      height: 4px;
      background-color: #d8d7b2;
      margin: 10px auto;
      width: 100%;
    }
    </style>
</head>
<body>
  <nav class="navbar">
  <img src="imgs/bb.jpg" alt="logo">
  <h2>Mommy Cake</h2>
  <a href="mommyCake.php"><i class="fas fa-home"></i>Accueil</a>
  <a href="#"><i class="fas fa-user"></i>Menu des Recettes</a>
  <a href="cake.php"><i class="fa-solid fa-phone"></i>Contact</a>
  <a href="favoris.php"><i class="fa-regular fa-heart"></i>Mes Favoris</a>
  <?php if (!isset($_SESSION['user'])): ?>
    <a href="cakeform.php"><button><i class="fa-regular fa-circle-user"></i> Se Connecter</button></a>
  <?php else: ?>
    <form method="get" style="display:inline;">
      <button type="submit" name="logout" value="true"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
    </form>

  <?php endif; ?>
</nav>
<hr>

<div class="container">
  <div class="card">
    <header class="card-header">
      &#9733; Mes Recettes Favorites
    </header>
    <section class="card-content" id="favoritesContent">
      <!-- Contenu injecté par JS -->
    </section>
  </div>
</div>

<script>
  const favoriteRecipes = <?= json_encode($favorites, JSON_UNESCAPED_UNICODE) ?>;

  function getFavoriteRecipeIds() {
    const favs = localStorage.getItem('favoriteRecipeIds');
    return favs ? JSON.parse(favs).map(Number) : [];
  }

  function removeFavoriteRecipeId(id) {
    const favs = getFavoriteRecipeIds().filter(favId => favId !== id);
    localStorage.setItem('favoriteRecipeIds', JSON.stringify(favs));
  }

  function renderFavorites() {
    const container = document.getElementById('favoritesContent');
    const favoriteIds = getFavoriteRecipeIds();
    const filteredRecipes = favoriteRecipes.filter(r => favoriteIds.includes(r.id));

    if (filteredRecipes.length === 0) {
      container.innerHTML = `
        <div class="empty-state">
          <p style="font-size: 48px; margin-bottom: 20px;">&#9829;</p>
          <p>Vous n'avez pas encore de recettes favorites.</p>
          <p>Parcourez nos délicieuses recettes et ajoutez celles qui vous plaisent !</p>
          <a href="mes recette.php" class="btn-explore">🔍 Explorer les recettes</a>
        </div>
      `;
      return;
    }

    container.innerHTML = '<ul></ul>';
    const ul = container.querySelector('ul');

    filteredRecipes.forEach(recipe => {
      const li = document.createElement('li');
      li.innerHTML = `
        <a href="mes recette.php?id=${recipe.id}">
          <img src="${recipe.imageUrl}" alt="${recipe.name}" />
        </a>
        <div class="recipe-info">
          <a href="mes recette.php?id=${recipe.id}" class="recipe-title">${recipe.name}</a>
          <p class="recipe-description">${recipe.description}</p>
          <span class="badge">${recipe.category}</span>
        </div>
        <button class="remove-btn" aria-label="Retirer ${recipe.name} des favoris">&times;</button>
      `;
      li.querySelector('.remove-btn').addEventListener('click', () => {
        removeFavoriteRecipeId(recipe.id);
        renderFavorites();
        alert(`${recipe.name} a été retiré de vos favoris.`);
      });
      ul.appendChild(li);
    });
  }

  // ❗ Optionnel : tester avec favoris par défaut (supprime ça plus tard)
  if (!localStorage.getItem('favoriteRecipeIds')) {
    localStorage.setItem('favoriteRecipeIds', JSON.stringify([1, 2]));
  }

  renderFavorites();

  // 🔄 Synchroniser entre onglets
  window.addEventListener('storage', (event) => {
    if (event.key === 'favoriteRecipeIds') {
      renderFavorites();
    }
  });
</script>

</body>
</html>
