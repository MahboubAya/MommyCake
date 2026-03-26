<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] != 2) {
    http_response_code(403);
    echo "Accès refusé.";
    exit;
}

$conn = new mysqli("localhost", "root", "123456789", "bd_mommy_cake");
if ($conn->connect_error) {
    die("❌ Erreur de connexion: " . $conn->connect_error);
}

$data = json_decode(file_get_contents("php://input"), true);

$titre = $data['titre'];
$description = $data['description'];
$image = $data['image']; // Chemin vers l'image
$ingredients = implode("\n", $data['ingredients']);
$preparation = implode("\n", $data['preparation']);
$conseils = implode("\n", $data['conseils']);

$status = 'pending';

$stmt = $conn->prepare("INSERT INTO recipes (titre, description, image, ingredients, preparation, conseils, status_re) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $titre, $description, $image, $ingredients, $preparation, $conseils, $status);

if ($stmt->execute()) {
    $new_id = $stmt->insert_id;
    echo json_encode([
        "success" => true,
        "recipe" => [
            "id_recipes" => $new_id,
            "titre" => $titre,
            "description" => $description,
            "image" => $image,
            "ingredients" => $data['ingredients'],
            "preparation" => $data['preparation'],
            "conseils" => $data['conseils'],
            "is_fav" => false
        ]
    ]);
} else {
    echo json_encode(["success" => false, "message" => "❌ Erreur lors de l'ajout : " . $conn->error]);
}

$stmt->close();
$conn->close();
?>
