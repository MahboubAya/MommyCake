<?php
$conn = new mysqli("localhost", "root", "123456789", "bd_mommy_cake");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_nom = 'admin';
$plainPassword = 'admin123';
$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
$id_role = 1; // admin
$email = 'admin@mommycake.com'; // required field

$sql = "INSERT INTO users (user_nom, pass, id_role, email) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("❌ Prepare failed: " . $conn->error);
}

$stmt->bind_param("ssis", $user_nom, $hashedPassword, $id_role, $email);

if ($stmt->execute()) {
    echo "✅ Admin user created successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
