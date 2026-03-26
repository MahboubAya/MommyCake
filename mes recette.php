<?php
session_start();

// Connexion à la base
$conn = new mysqli("localhost", "root", "123456789", "bd_mommy_cake");
if ($conn->connect_error) {
    die("❌ Erreur de connexion : " . $conn->connect_error);
}

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    setcookie("user_nom", "", time() - 3600, "/");
    header("Location: index.php");
    exit();
}

// Récupération des filtres
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$dietary = isset($_GET['dietary']) && is_array($_GET['dietary']) ? $_GET['dietary'] : [];

// Construction SQL
$sql = "SELECT * FROM recipes";
$conditions = [];
$params = [];
$types = "";

if ($search !== '') {
    $search_param = "%$search%";
    $conditions[] = "(titre LIKE ? OR description LIKE ? OR ingredients LIKE ?)";
    $types .= "sss";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if ($category !== '') {
    $conditions[] = "categorie = ?";
    $types .= "s";
    $params[] = $category;
}

if (!empty($dietary)) {
    foreach ($dietary as $d) {
        $conditions[] = "dietary LIKE ?";
        $types .= "s";
        $params[] = "%$d%";
    }
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("❌ Erreur de préparation : " . $conn->error);
}
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$recipes = [];
while ($row = $result->fetch_assoc()) {
    $recipes[] = [
        "id_recipes" => $row["id_recipes"],
        "titre" => $row["titre"],
        "description" => $row["description"],
        "categorie" => $row["categorie"],
        "image" => $row["image"],
        "ingredients" => explode("\n", $row["ingredients"]),
        "preparation" => explode("\n", $row["preparation"]),
        "conseils" => explode("\n", $row["conseils"])
    ];
}
$stmt->close();
$conn->close();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Cartes de Recettes</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
     body {
      font-family: sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 0px;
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
    .cards-container {
      display: flex;
      flex-wrap: wrap;
      gap: 50px;
      justify-content: center;
      padding: 20px 0;
    }
    .card {
      width: 350px;
      height: 420px;
      perspective: 1000px;
    }
    .card-inner {
      position: relative;
      width: 100%;
      height: 100%;
      transition: transform 0.8s;
      transform-style: preserve-3d;
      cursor: pointer;
    }
    .card-inner.flipped {
      transform: rotateY(180deg);
    }
    .card-face {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      background: #fff;
      display: flex;
      flex-direction: column;
    }
    .card-front {
      padding: 16px;
      justify-content: space-between;
    }
    .header {
      font-size: 20px;
      font-weight: bold;
      text-align: center;
    }
    .content {
      display: flex;
      align-items: center;
      margin-top: 10px;
    }
    .content img {
      width: 190px;
      height: 280px;
      object-fit: cover;
      border-radius: 10px;
    }
    .desc {
      flex: 1;
      padding-left: 10px;
      font-size: 14px;
      display: flex;
      align-items: center;
    }
    .desc-icon {
      margin-right: 5px;
      color: #555;
    }
    .stars {
      margin-top: 10px;
      text-align: center;
    }
    .star {
      font-size: 24px;
      color: lightgray;
      cursor: pointer;
      user-select: none;
      transition: color 0.3s;
    }
    .star.checked {
      color: gold;
    }
    .card-back {
      transform: rotateY(180deg);
    }
    .scroll-content {
      padding: 16px;
      overflow-y: auto;
      flex: 1;
      font-size: 14px;
    }
    .copy-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 16px;
    }
    .copy-btn {
      background: #333;
      color: white;
      border: none;
      padding: 8px 12px;
      cursor: pointer;
      font-size: 14px;
      border-radius: 6px;
    }
    .heart {
      cursor: pointer;
      font-size: 24px;
      color: #aaa;
      transition: color 0.3s;
    }
    .heart.liked {
      color: red;
    }
    .back-title {
      font-weight: bold;
      font-size: 16px;
      margin-bottom: 10px;
    }

    
    .card.add-card {
      height: auto;
      perspective: none;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .card.add-card .card-face {
      position: static;
      width: auto;
      height: auto;
      box-shadow: none;
      border-radius: 10px;
      background: #fff;
      padding: 16px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .card.add-card input[type="text"],
    .card.add-card textarea {
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 8px;
      font-size: 14px;
      font-family: inherit;
      resize: none;
    }
    .card.add-card input[type="file"] {
      margin-top: 10px;
    }
    .card.add-card button {
      align-self: flex-start;
      margin-top: 10px;
      background-color: #f9cdd5;
      border: none;
      color: #333;
      font-weight: bold;
      cursor: pointer;
      border-radius: 6px;
      padding: 8px 16px;
      transition: background-color 0.3s;
    }
    .card.add-card button:hover {
      background-color: #d1a4d1;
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

<div class="cards-container" id="cards-container">
<?php if (!empty($_SESSION['user']) && $_SESSION['user']['id_role'] == 2): ?>
  <div class="card add-card">
    <div class="card-face">
      <input type="text" id="new-title" placeholder="Titre de la recette">
      <input type="text" id="new-categories" placeholder="Catégorie">
      <textarea id="new-description" placeholder="Description"></textarea>
      <textarea id="new-ingredients" placeholder="Ingrédients (un par ligne)"></textarea>
      <textarea id="new-preparation" placeholder="Préparation (une étape par ligne)"></textarea>
      <textarea id="new-conseils" placeholder="Conseils"></textarea>
      <input type="file" id="new-image" accept="image/*">
      <button onclick="addNewRecipe()">💾 Enregistrer la recette</button>
    </div>
  </div>
<?php endif; ?>

<?php if (empty($recipes)): ?>
  <p style="text-align:center; font-size:18px;">Aucune recette trouvée avec ces critères. 🍰</p>
<?php endif; ?>

<?php foreach ($recipes as $recette): ?>
  <div class="card">
    <div class="card-inner" onclick="this.classList.toggle('flipped')">
      <div class="card-face card-front">
        <div class="header"><?= htmlspecialchars($recette['titre']) ?></div>
        <div class="content">
          <img src="<?= htmlspecialchars($recette['image']) ?>" alt="image recette">
          <div class="desc">
            <div class="desc-icon"><i class="fa-solid fa-utensils"></i></div>
            <div class="desc-text"><?= htmlspecialchars($recette['description']) ?></div>
          </div>
        </div>
        <div class="stars">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <span class="star" data-index="<?= $i ?>" onclick="rateStar(event)">★</span>
          <?php endfor; ?>
        </div>
      </div>
      <div class="card-face card-back">
        <div class="scroll-content">
          <p class="back-title"><?= htmlspecialchars($recette['titre']) ?></p>
          <p><strong>🧑‍🍳 Ingrédients</strong></p>
          <?php foreach ($recette['ingredients'] as $i): ?><p><?= htmlspecialchars($i) ?></p><?php endforeach; ?>
          <p><strong>🍽️ Préparation</strong></p>
          <?php foreach ($recette['preparation'] as $p): ?><p><?= htmlspecialchars($p) ?></p><?php endforeach; ?>
          <p><strong>📝 Conseils</strong></p>
          <?php foreach ($recette['conseils'] as $c): ?><p><?= htmlspecialchars($c) ?></p><?php endforeach; ?>
        </div>
        <div class="copy-container">
          <button class="copy-btn" onclick="event.stopPropagation(); copyRecipeText(this)">📋 Copier</button>
          <span class="heart ${recipe.is_fav ? 'liked' : ''}" 
          data-recipe-id="${recipe.id_recipes}" 
          onclick="event.stopPropagation(); toggleHeart(event, this)">
          <i class="fa-solid fa-heart"></i>
        </span>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>


<script>
function rateStar(event) {
  event.stopPropagation();
  const clickedIndex = parseInt(event.target.getAttribute('data-index'));
  const stars = event.target.parentElement.querySelectorAll('.star');
  stars.forEach((star, index) => {
    star.classList.toggle('checked', index < clickedIndex);
  });
}

function toggleHeart(event, el) {
  event.stopPropagation();

  const icon = el.querySelector('i');
  const recipeId = parseInt(el.getAttribute('data-recipe-id'));
  const liked = el.classList.contains('liked');
  const action = liked ? 'remove' : 'add';

  fetch('ajouter_fav.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id_recipes: recipeId, action: action })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      // Toggle the heart visually
      el.classList.toggle('liked');
      if (liked) {
        icon.classList.replace('fa-solid', 'fa-regular');
        el.style.color = '#999'; 
      } else {
        icon.classList.replace('fa-regular', 'fa-solid');
        el.style.color = 'red'; 
      }
    } else {
      alert("❌ Erreur: " + (data.message || "Impossible de mettre à jour les favoris."));
    }
  })
  .catch(() => alert("❌ Erreur réseau. Veuillez réessayer."));
}



function copyRecipeText(btn) {
  const text = btn.closest('.card-back').querySelector('.scroll-content').innerText;
  navigator.clipboard.writeText(text).then(() => alert("Recette copiée !"));
}
function addNewRecipe() {
  const title = document.getElementById('new-title').value.trim();
  const description = document.getElementById('new-description').value.trim();
  const ingredients = document.getElementById('new-ingredients').value.trim().split('\n').filter(l => l);
  const preparation = document.getElementById('new-preparation').value.trim().split('\n').filter(l => l);
  const conseils = document.getElementById('new-conseils').value.trim().split('\n').filter(l => l);
  const imageInput = document.getElementById('new-image');
  const file = imageInput.files[0];

  if (!title || !description) {
    alert('Veuillez remplir les champs obligatoires.');
    return;
  }

  // Simulate image upload (you can replace this logic with actual upload later)
  const imageUrl = file ? URL.createObjectURL(file) : 'placeholder.png';

  fetch('ajouter_recette.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      titre: title,
      description: description,
      image: imageUrl,
      ingredients: ingredients,
      preparation: preparation,
      conseils: conseils
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      addRecipeCardToDOM(data.recipe);
      alert("✅ Recette ajoutée !");
      document.getElementById('new-title').value = '';
      document.getElementById('new-description').value = '';
      document.getElementById('new-ingredients').value = '';
      document.getElementById('new-preparation').value = '';
      document.getElementById('new-conseils').value = '';
      imageInput.value = '';
    } else {
      alert(data.message || "❌ Une erreur est survenue.");
    }
  });
}
function addRecipeCardToDOM(recipe) {
  const newCard = document.createElement('div');
  newCard.className = 'card';
  newCard.innerHTML = `
    <div class="card-inner" onclick="this.classList.toggle('flipped')">
      <div class="card-face card-front">
        <div class="header">${recipe.titre}</div>
        <div class="content">
          <img src="${recipe.image}" alt="image recette" />
          <div class="desc">
            <div class="desc-icon"><i class="fa-solid fa-utensils"></i></div>
            <div class="desc-text">${recipe.description}</div>
          </div>
        </div>
        <div class="stars">
          ${[...Array(5)].map((_, i) => `<span class="star" data-index="${i + 1}" onclick="rateStar(event)">★</span>`).join('')}
        </div>
      </div>
      <div class="card-face card-back">
        <div class="scroll-content">
          <p class="back-title">${recipe.titre}</p>
          <p><strong>🧑‍🍳 Ingrédients</strong></p>
          ${recipe.ingredients.map(i => `<p>${i}</p>`).join('')}
          <p><strong>🍽️ Préparation</strong></p>
          ${recipe.preparation.map(i => `<p>${i}</p>`).join('')}
          <p><strong>📝 Conseils</strong></p>
          ${recipe.conseils.map(i => `<p>${i}</p>`).join('')}
        </div>
        <div class="copy-container">
          <button class="copy-btn" onclick="event.stopPropagation(); copyRecipeText(this)">📋 Copier</button>
         <span class="heart ${recipe.is_fav ? 'liked' : ''}" data-recipe-id="${recipe.id_recipes}" onclick="event.stopPropagation(); toggleHeart(event, this)" style="cursor:pointer; color: ${recipe.is_fav ? 'red' : '#999'};">
          <i class="${recipe.is_fav ? 'fa-solid' : 'fa-regular'} fa-heart"></i>
]       </span>

        </div>
      </div>
    </div>
  `;
  document.getElementById('cards-container').appendChild(newCard);
}
//  filter 
document.getElementById("search-trigger").addEventListener("click", function () {
  document.getElementById("popover-content").classList.toggle("active");
});


</script>

</body>
</html>