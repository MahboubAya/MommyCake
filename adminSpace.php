<?php
session_start();

// Check if the user is an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: mommyCake.php");
    exit();
}

// Connect to DB
$conn = new mysqli("localhost", "root", "123456789", "bd_mommy_cake");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Approve/reject action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_recipes'], $_POST['action'])) {
    $id_recipes = intval($_POST['id_recipes']);
    $action = $_POST['action'];

    if ($action === 'approve' || $action === 'reject') {
        // If approved, record into approvals table
        if ($action === 'approve') {
            $admin_id = $_SESSION['user']['id_user'] ?? 0; // assumes id_user is stored in session
            $stmt = $conn->prepare("INSERT INTO approvals (id_recipes, id_admin) VALUES (?, ?)");
            if (!$stmt) {
                die("❌ Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("ii", $id_recipes, $admin_id);
            $stmt->execute();
            $stmt->close();
        }

        // Update recipe status instead of deleting
        $new_status = ($action === 'approve') ? 'approved' : 'rejected';

        $stmt2 = $conn->prepare("UPDATE recipes SET status_re = ? WHERE id_recipes = ?");
        if (!$stmt2) {
            die("❌ Update prepare failed: " . $conn->error);
        }
        $stmt2->bind_param("si", $new_status, $id_recipes);
        $stmt2->execute();
        $stmt2->close();

        // Refresh page to show updates
        echo "<meta http-equiv='refresh' content='0'>";
    }
}

// Fetch all pending recipes only
$sql = "SELECT r.id_recipes, r.titre, r.description, r.image, r.ingredients, r.preparation, r.conseils, u.user_nom
        FROM recipes r
        JOIN users u ON r.id_user = u.id_user
        WHERE r.status_re = 'pending'";

$result = $conn->query($sql);
?>

<?php
if (isset($_GET['logout'])) {
    session_destroy();
    setcookie("user_nom", "", time() - 3600, "/");
    header("Location: mommyCake.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Recettes à valider</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- <script src="momy.js"></script> -->
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: url(bck2.jpg);
    }
  /* la bare de navigation */
    .navbar {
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

    /* Conteneur principal après la barre */


    .content img {
      width: 900px;
      max-width: 100%;
      border-radius: 8px;
      height: 300px;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: auto;
      margin-top: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc
    }
  


    .content .texte {
      max-width: 400px;
      background-color: rgba(255, 255, 255, 0.7);
      padding: 20px;
      border-radius: 8px;
    }


    .overlay-text {
      position: absolute;
      top: 45%;
      /* remonte un peu le texte */
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: rgba(255, 255, 255, 0.8);
      padding: 25px 30px;
      border-radius: 10px;
      text-align: center;
    }

    .overlay-text h1 {
      margin: 0;
      font-style: italic;
      color: #52600a;
    }

    .overlay-text h4 {
      margin-top: 10px;
      text-decoration: underline;
      color: #d1a481;
    }
/* la ligne qui separe le nav et l'image */
    hr {
      border: none;
      height: 4px;
      background-color:rgb(149, 15, 136);
      margin: 10px auto;
      width: 100%;
    }
/* la bare de recherche */

ttt
    .popover-container {
      position: relative;
      max-width: 500px;
      margin: 40px auto;
      z-index: 10;
     
    }

    .search-box {
      border: 1.5px solid #dca4c4;
      padding: 12px 15px;
      border-radius:15px;
      cursor: pointer;
      background: #fff7fb;
      width: 90%;
      max-width: 700px;
      margin: auto;
      box-shadow: inset 0 2px 6px rgba(194, 108, 166, 0.2);
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
     user-select: none;

    }
    .search-box:hover,
    .search-box:focus-within {
    border-color: #a3477e;
    box-shadow: inset 0 2px 10px rgba(163, 71, 126, 0.4);
    }
    
    

    .input-wrapper input {
      width: 90%;
      padding: 10px 12px;
      border: 1.5px solid #dca4c4;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 500;
      color: #5d3a58;
      background: #fff7fb;
      box-shadow: inset 0 2px 6px rgba(194, 108, 166, 0.15);
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
      outline: none;
      cursor: text;

    }
    
    .input-wrapper input::placeholder {
       color: #a87ba5;
       font-style: italic;
    }

   .input-wrapper input:focus {
      border-color: #a3477e;
      box-shadow: inset 0 2px 10px rgba(163, 71, 126, 0.4);
   }


    @media (max-width: 500px) {
     .search-box {
      width: 90%;
     }
     .popover-content {
       width: 90%;
      padding: 20px 25px;
    }
    }

    .popover-content {
     display: none;
     position: fixed;
     top: 50%;
     left: 50%;
     transform: translate(-50%, -50%);
     width: 90%;
     max-width: 500px;
     background: #fff0f5;
     border: 1px solid #ccc;
     border-radius: 15px;
     box-shadow: 0 10px 25px rgba(197, 136, 180, 0.3);
     padding:  30px 35px;
     z-index: 9999;
     font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
     color: #3c2f3a;
     transition: opacity 0.3s ease;
   }    


    .section {
      margin-bottom: 20px;
    }

    .section-title {
      font-weight: 700;
      font-size: 1.1rem;
      margin-bottom: 12px;
      color: #a3477e;
    }

    label {
      display: block;
      margin-top: 5px;
     color: #5d3a58;
     font-weight: 500;
    }
    select {
       width: 100%;
       padding: 8px 12px;
       border-radius: 10px;
       border: 1.5px solid #dca4c4;
       background: #fff7fb;
       font-size: 0.95rem;
       color: #6a4a69;
       transition: border-color 0.3s ease;
    }
    select:hover,
    select:focus {
      border-color: #a3477e;
      outline: none;
    }


    input[type="checkbox"] {
      margin-right: 10px;
      accent-color: #c26ca6;
      cursor: pointer;
    }
    #overlay {
     display: none;
     position: fixed;
     top: 0;
     left: 0;
     width: 100%;
     height: 100%;
     background: rgba(0, 0, 0, 0.4);
     backdrop-filter: blur(4px);
     z-index: 9998;
}
/* le texe  */
  .container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    
}

.content-box {
  background-color: #f1ddc9;
  text-align: center;
  padding: 40px 20px;
  width: 90%; 
  max-width: 800px; 
  margin: 40px auto;
  margin-top: 10px; 
  border: 1px solid #ddd;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  
}

.heart {
  font-size: 24px;
  color: #b36fa2;
  margin-bottom: 20px;
}

.intro {
  font-size: 20px;
  line-height: 1.6;
  color: #333;
}

.footer {
  font-size: 12px;
  margin-top: 40px;
  color: #444;
}

.heart {
  font-size: 24px;
  color: #b36fa2;
  margin-bottom: 20px;
  animation: heartbeat 1s infinite;
  transform-origin: center;
}

@keyframes heartbeat {
  0%, 100% {
    transform: scale(1);
  }
  25% {
    transform: scale(1.2);
  }
  50% {
    transform: scale(1);
  }
  75% {
    transform: scale(1.1);
  }
}

  </style>
</head>
<body>

<nav class="navbar">
  <img src="imgs/bb.jpg" alt="logo">
  <h2>Mommy Cake</h2>
  <a href=""><i class="fas fa-home"></i>Accueil</a>
  <a href="mes recette.php"><i class="fas fa-user"></i>Menue des Recette</a>
  <a href="cake.php"><i class="fa-solid fa-phone"></i>Contact</a>
  <a href="favoris.php"><i class="fa-regular fa-heart"></i>Mes Favories</a>
  <?php if (isset($_SESSION['id_role']) && $_SESSION['id_role'] == 1): ?>
    <a href="adminSpace.php"><i class="fas fa-user-shield"></i>Admin Dashboard</a>
  <?php endif; ?>
  <?php if (!isset($_SESSION['user'])): ?>
    <a href="cakeform.php"><button><i class="fa-regular fa-circle-user"></i> Se Connecter</button></a>
  <?php else: ?>
  <form method="get" style="display:inline;">
    <button type="submit" name="logout" value="true"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
  </form>
  <?php endif; ?>
</nav>
  <hr>

<h2>🌟-_- 🌟Espace Admin - Recettes en attente🌟(-__-)🌟</h2>

<?php if ($result && $result->num_rows > 0): ?>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Titre</th>
      <th>Image</th>
      <th>Description</th>
      <th>Ingrédients</th>
      <th>Préparation</th>
      <th>Conseils</th>
      <th>Auteur</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['id_recipes']) ?></td>
      <td><?= htmlspecialchars($row['titre']) ?></td>
      <td><img src="<?= htmlspecialchars($row['image']) ?>" alt="Image recette"></td>
      <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
      <td><?= nl2br(htmlspecialchars($row['ingredients'])) ?></td>
      <td><?= nl2br(htmlspecialchars($row['preparation'])) ?></td>
      <td><?= nl2br(htmlspecialchars($row['conseils'])) ?></td>
      <td><?= htmlspecialchars($row['user_nom']) ?></td>
      <td>
        <form method="POST">
          <input type="hidden" name="id_recipes" value="<?= $row['id_recipes'] ?>">
          <button type="submit" name="action" value="approve" class="approve">✅ Approuver</button>
          <button type="submit" name="action" value="reject" class="reject">❌ Rejeter</button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php else: ?>
  <p>Aucune recette en attente pour le moment.</p>
<?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
