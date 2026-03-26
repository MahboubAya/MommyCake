<?php
session_start(); 
if (isset($_GET['logout'])) {
    session_destroy();
    setcookie("user_nom", "", time() - 3600, "/");
    header("Location: mommyCake.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/08ca69cc12.js" crossorigin="anonymous"></script>
    <title>contact</title>

     <style>
        body {
  margin: 0;
  padding: 0;
  background-color: #efe4dc;
  background: url(bck5.jpg);
;
}
h4{
  font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
  text-align: center;
  color: #222;
  font-style: italic;
  margin-top: 90px;
}

ul {
  display: flex;
  justify-content: center;
  gap: 40px;
  margin-top: 80px;
}

ul li {
  list-style: none;
  text-align: center;
}

ul li span {
  margin-top: 10px;
  display: block;
  font-size: 14px;
  color: #333;
}

/* Style for the round icons */
ul li a {
  width: 80px;
  height: 80px;
  text-align: center;
  line-height: 80px;
  font-size: 35px;
  display: block;
  border-radius: 50%;
  position: relative;
  overflow: hidden;
  border: 3px solid #eee;
  color: white;
  background-color: #a3a1a1;
  transition: transform 0.3s ease-in-out;
  z-index: 1;
}

/* Hover background colors */
ul li a::before {
  content: "";
  position: absolute;
  top: 100%;
  left: 0;
  width: 100%;
  height: 100%;
  transition: 0.3s;
  z-index: -1;
}

ul li a:hover::before {
  top: 0;
}

ul li a.facebook::before {
  background-color: #3b5998;
}

ul li a.email::before {
  background-color: #a81e1e;
}

ul li a.instagram::before {
  background: radial-gradient(circle at 30% 40%, #feda75, #d62976, #962fbf);
}

ul li a.whatsapp::before {
  background-color: #25D366;
}

ul li a:hover {
  transform: scale(1.1);
  color: white;
}

/* Rotate the icon on hover */
ul li a i {
  transition: transform 0.6s ease;
  display: inline-block;
}

ul li a:hover i {
  transform: rotate(360deg);
}


/* nav bar */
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

    .icon-group {
    display: flex;
    flex-direction: column;
    align-items: center;
   margin: 0 15px;
    }
    hr{
      border: none;
      height: 4px;
      background-color: #d0a77b;
      margin: 10px auto;
      width: 100%;
    }



    </style>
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
</head>
<body>

  

  <nav class="navbar">
  <img src="imgs/bb.jpg" alt="logo">
  <h2>Mommy Cake</h2>
    <a href="mommyCake.php"><i class="fas fa-home"></i>Accueil</a>
    <a href="mes recette.php" class="private-link"><i class="fas fa-user"></i>Menue des Recette</a>
    <a href=""><i class="fa-solid fa-phone"></i>Contact</a>
    <a href="favoris.php" class="private-link"><i class="fa-regular fa-heart"></i>Mes Favories</a>
    <?php if (!isset($_SESSION['user'])): ?>
    <a href="cakeform.php"><button><i class="fa-regular fa-circle-user"></i> Se Connecter</button></a>
    <?php else: ?>
    <form method="get" style="display:inline;">
      <button type="submit" name="logout" value="true"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
    </form>
    <?php endif; ?>
  </nav>
  <hr>



  <h4>we will happy if you contact us and tell us how you find the web site hope you enjoye it </h4>
<div class="moving">
    <ul>
        <li>
          <a href="https://www.facebook.com/profile.php?id=61576860297833" class="facebook"><i class="fa-brands fa-facebook"></i></a>
          <span class="icon-group">facebook</span> 
        </li>
        <li>
            <a href="mailto:cakemommy37@gmail.com" class="email"><i class="fa-solid fa-envelope"></i></a>
            <span class="icon-group">Email</span> 

        </li>
        <li> 
          <a href="https://www.instagram.com/momm_ycake08/" class="instagram"><i class="fa-brands fa-instagram"></i></a>
          <span class="icon-group">instagram</span> 

        </li>
        <li>
           <a href="https://wa.me/212640718606" class="whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
           <span class="icon-group">whatsapp</span>
        </li>
    </ul>
   
</div>
<script>
  document.querySelectorAll('a').forEach(link => {
    link.setAttribute('target', '_blank');
    link.setAttribute('rel', 'noopener noreferrer');
  });
</script>
    
</body>
</html>
