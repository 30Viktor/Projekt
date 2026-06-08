<?php
require 'session.php';
require 'db.php';

$id_car = (int)($_POST['id_car'] ?? 0);
$ocena = (int)($_POST['ocena'] ?? 0);
$tresc = trim($_POST['tresc'] ?? '');
$login = $_SESSION['login'] ?? null;

if ($id_car === 0 || $ocena < 1 || $ocena > 5 || !$login) {
    echo "Błędne dane recenzji.";
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO reviews (id_car, nick, ocena, tresc)
    VALUES (:id_car, :nick, :ocena, :tresc)
");
$stmt->execute([
    ':id_car' => $id_car,
    ':nick' => $login,
    ':ocena' => $ocena,
    ':tresc' => $tresc
]);

header("Location: details.php?id=" . $id_car);
exit;
