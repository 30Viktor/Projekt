<?php
require "session.php";
require "db.php";

if (!isset($_POST['id_car']) || !isset($_SESSION['id'])) {
    echo "blad";
    exit;
}

$id_car = (int)$_POST['id_car'];
$id_user = (int)$_SESSION['id'];

if ($id_car <= 0 || $id_user <= 0) {
    echo "blad";
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM favourites WHERE id_car = ? AND id_user = ?");
$stmt->execute([$id_car, $id_user]);
$exists = $stmt->fetch();

if ($exists) {
    $del = $pdo->prepare("DELETE FROM favourites WHERE id_car = ? AND id_user = ?");
    $del->execute([$id_car, $id_user]);
    echo "usunieto";
} else {
    $ins = $pdo->prepare("INSERT INTO favourites (id_car, id_user) VALUES (?, ?)");
    $ins->execute([$id_car, $id_user]);
    echo "dodano";
}
