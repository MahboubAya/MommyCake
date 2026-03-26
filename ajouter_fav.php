<?php
session_start();
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "123456789", "bd_mommy_cake");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Erreur de connexion DB']);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

$id_user = intval($_SESSION['id_user'] ?? ($_SESSION['user']['id_user'] ?? 0));
$id_recette = intval($input['id_recipes'] ?? 0);
$action = $input['action'] ?? '';

if (!$id_user || !$id_recette || !$action) {
    echo json_encode(['success' => false, 'message' => 'Données manquantes']);
    exit;
}

if ($action === 'add') {
    $stmt = $conn->prepare("INSERT IGNORE INTO favorites (id_user, id_recipes) VALUES (?, ?)");
    $stmt->bind_param("ii", $id_user, $id_recette);
    if (!$stmt->execute()) {
        echo json_encode(['success' => false, 'message' => 'Erreur SQL: ' . $stmt->error]);
        exit;
    }
    echo json_encode(['success' => true, 'message' => 'Favori ajouté']);
} elseif ($action === 'remove') {
    $stmt = $conn->prepare("DELETE FROM favorites WHERE id_user = ? AND id_recipes = ?");
    $stmt->bind_param("ii", $id_user, $id_recette);
    if (!$stmt->execute()) {
        echo json_encode(['success' => false, 'message' => 'Erreur SQL: ' . $stmt->error]);
        exit;
    }
    echo json_encode(['success' => true, 'message' => 'Favori retiré']);
} else {
    echo json_encode(['success' => false, 'message' => 'Action invalide']);
}

$conn->close();
?>