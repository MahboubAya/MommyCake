<?php
session_start();

// Connect to the database
$conn = new mysqli("localhost", "root", "123456789", "bd_mommy_cake");
if ($conn->connect_error) {
    die("❌ Erreur de connexion : " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Get the first user ID from the users table
$result = $conn->query("SELECT id_user FROM users LIMIT 1");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $id_user = $row['id_user'];
} else {
    die("❌ Aucun utilisateur trouvé. Veuillez vous inscrire d'abord.");
}

// Load and parse the JSON file
$jsonFile = "Recipes.json";
$jsonData = file_get_contents($jsonFile);
if (!$jsonData) {
    die("❌ Impossible de lire le fichier $jsonFile");
}

$recipes = json_decode($jsonData, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    die("❌ Erreur JSON: " . json_last_error_msg());
}

// Prepare the SQL statement
$sql = "INSERT INTO recipes 
    (description, image, ingredients, temps, preparation, conseils, id_user, status_re, titre, dietary, categorie) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("❌ Erreur lors de la préparation : " . $conn->error);
}

$status_re = 'pending';

foreach ($recipes as $recipe) {
    $description = $recipe['description'] ?? '';
    $image = $recipe['image'] ?? '';
    $ingredients = !empty($recipe['ingredients']) ? json_encode($recipe['ingredients'], JSON_UNESCAPED_UNICODE) : '';
    $preparation = !empty($recipe['preparation']) ? json_encode($recipe['preparation'], JSON_UNESCAPED_UNICODE) : '';
    $conseils = !empty($recipe['conseils']) ? json_encode($recipe['conseils'], JSON_UNESCAPED_UNICODE) : '';
    $temps = $recipe['temps'] ?? '';
    $titre = $recipe['titre'] ?? '';
    $dietary = $recipe['dietary'] ?? '';
    $categorie = '';

    if (isset($recipe['categories']) && is_array($recipe['categories'])) {
        $categorie = implode(', ', $recipe['categories']);
    }

    try {
        $stmt->bind_param(
            "ssssssissss",
            $description,
            $image,
            $ingredients,
            $temps,
            $preparation,
            $conseils,
            $id_user,
            $status_re,
            $titre,
            $dietary,
            $categorie
        );
        $stmt->execute();
        echo "✅ Recette insérée : " . htmlspecialchars($titre) . "<br>";
    } catch (Exception $e) {
        echo "❌ Erreur pour " . htmlspecialchars($titre) . " : " . $e->getMessage() . "<br>";
    }
}

$stmt->close();
$conn->close();
?>
