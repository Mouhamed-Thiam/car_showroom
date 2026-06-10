<?php
require 'config/database.php';
$username = 'admin';
$plain_password = 'admin123';

$query = "SELECT * FROM administrateurs WHERE username = :username";
$stmt = $pdo->prepare($query);
$stmt->execute(['username' => $username]);
$admin = $stmt->fetch();

if ($admin) {
    echo "Utilisateur trouvé : " . $admin['username'] . "<br>";
    echo "Hash stocké : " . $admin['password'] . "<br>";
    if (password_verify($plain_password, $admin['password'])) {
        echo "✅ Mot de passe valide";
    } else {
        echo "❌ Mot de passe invalide";
    }
} else {
    echo "❌ Utilisateur non trouvé";
}
?>