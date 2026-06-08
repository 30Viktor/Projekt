<?php
require 'session.php';
require 'db.php';

$id_car = (int)($_POST['id_car'] ?? 0);
$data_od = $_POST['data_od'] ?? '';
$data_do = $_POST['data_do'] ?? '';
$id_user = (int)$_SESSION['id'];

if ($id_car <= 0 || !$data_od || !$data_do) {
    echo "Błędne dane.";
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO rentals (id_user, id_car, data_od, data_do, status)
    VALUES (:id_user, :id_car, :data_od, :data_do, 'aktywne')
");
$stmt->execute([
    ':id_user' => $id_user,
    ':id_car' => $id_car,
    ':data_od' => $data_od,
    ':data_do' => $data_do
]);

header("Location: my_rentals.php");
exit;
