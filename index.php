<?php
session_start();

if (isset($_GET['logout'])) {
   
    session_destroy();

    setcookie("user_nom", "", time() - 3600, "/");

    header("Location: index.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Barre de Navigation Horizontale</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- <script src="momy.js"></script> -->
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: url(bck4.jpg);
    }
  /* la bare de navigation */
    .navbar {
      background-color:rgb(242, 194, 203);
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
      background-color: #d8d7b2;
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
  
<script>
  fetch('birthday-cake.html')
    .then(response => response.text())
    .then(data => {
      document.getElementById('birthday-content').innerHTML = data;
    })
    .catch(error => console.error('Erreur de chargement :', error));
   setTimeout(() => {
    const message = document.getElementById("message");
    if (message) {
      message.remove(); // ou message.style.display = "none";
    }
  }, 9000); // 9000 ms = 9 secondes
  setTimeout(() => {
    const cake = document.querySelector('.cake');
    const svgCake = document.getElementById('cake');

    if (cake) cake.style.display = 'none';
    if (svgCake) svgCake.style.display = 'none';
  }, 8000);  
</script>
<script>
  const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
</script>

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

<body>

  <nav class="navbar">
    <img src="imgs/bb.jpg" alt="logo">
    <h2>Mommy Cake</h2>
    <a href=""><i class="fas fa-home"></i>Accueil</a>
    <a href="mes recette.php" class="private-link"><i class="fas fa-user"></i>Menue des Recette</a>
    <a href="cake.php" z><i class="fa-solid fa-phone"></i>Contact</a>
    <a href="favoris.php" class="private-link"><i class="fa-regular fa-heart"></i>Mes Favories</a>
    <?php if (isset($_SESSION['id_role']) && $_SESSION['id_role'] == 1): ?>
    <a href="adminSpace.php">Admin Dashboard</a>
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
  <div id="birthday-content"></div>
  <div class="content">
    <img src="imgs/ww.jpg" alt="Image descriptive">
    <div class="overlay-text">
      <h1>Welcome to Mommy Recipes</h1>
      <h4>Discover your favorite cake recipe</h4>
    </div>
  </div>

  <div class="popover-container">
    <div id="search-trigger" class="search-box" tabindex="0">
      <label for="search" class="label">Search & Filter</label>
      <div class="input-wrapper">
        <input type="text" id="search" placeholder="Search by name, ingredient... (click for more filters)">
      </div>
    </div>
    <div id="popover-content" class="popover-content">
      <div class="section">
        <label for="category">Category</label>
        <select id="category">            
          <optgroup label="Types de gâteaux">
            <option>Traditionnel</option>
            <option>Sans cuisson</option>
            <option>Mug cake</option>
            <option>Gâteau roulé</option>
            <option>Layer cake</option>
            <option>Cheesecake</option>
            <option>Brownie</option>
            <option>Fondant</option>
            <option>Cookies</option>
            <option>Macaron</option>
            <option>Tiramisu</option>
          </optgroup>
          <optgroup label="Ingrédients principaux">
            <option>Chocolat noir</option>
            <option>Fruits rouges</option>
            <option>Citron</option>
            <option>Noix de coco</option>
            <option>Banane</option>
            <option>Carotte</option>
            <option>Noisette</option>
            <option>Café</option>
            <option>Spéculoos</option>
            <option>Matcha</option>
            <option>Framboise</option>
            <option>Pistache</option>
            <option>Pistache</option>
            <option>Châtaigne</option>
            <option>Beurre de cacahuète</option>
            <option>Miel</option>
            <option>Thé vert</option>
            <option>Orgeat</option>
          </optgroup>
          <optgroup label="Régimes alimentaires">
            <option>Sans gluten</option>
            <option>Sans lactose</option>
            <option>Végan</option>
            <option>Sans œufs</option>
            <option>Allégé</option>
          </optgroup>
          <optgroup label="Occasions">
            <option>Anniversaire</option>
            <option>Mariage</option>
            <option>Noël</option>
            <option>Halloween</option>
            <option>Pour enfants</option>
          </optgroup>
        </select>
      </div>
      <div class="section">
        <p class="section-title">Dietary Restrictions</p>
        <label><input type="checkbox"> Gluten-Free</label>
        <label><input type="checkbox"> Vegan</label>
        <label><input type="checkbox"> Vegetarian</label>
        <label><input type="checkbox"> Dairy-Free</label>
        <label><input type="checkbox"> Nut-Free</label>
      </div>
    </div>
  </div>
  <script>
     const trigger = document.getElementById("search-trigger");
const search = document.getElementById("search");
const popover = document.getElementById("popover-content");

function showPopover() {
  popover.style.display = "block";
  document.getElementById("overlay").style.display = "block";
}

function hidePopover(event) {
  if (!popover.contains(event.target) && !trigger.contains(event.target)) {
    popover.style.display = "none";
    document.getElementById("overlay").style.display = "none";
  }
}


trigger.addEventListener("dblclick", function () {
  showPopover();
});


document.addEventListener("click", hidePopover);
  </script>

   <div class="container">
    <div class="content-box">
      <div class="heart">♥</div>
      <p class="intro">
        <em>Welcome to Mommy Recipes,<br>
        your go-to place for<br>
        delightful and easy-to-make<br>
        sweet treats like cakes,<br>
        brownies, cookies, and more.<br>
        Explore our collection of<br>
        mouth-watering recipes and<br>
        get ready to indulge in some<br>
        homemade goodness.</em>
      </p>
      <p class="footer">Happy Baking,<br>The Mommy Recipes Team</p>
    </div>
  </div>

</body>
<div id="overlay"></div>


</html>