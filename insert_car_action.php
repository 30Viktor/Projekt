<?php
require 'admin_guard.php';
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: insert_car.php");
    exit;
}

$marka = trim($_POST['marka']);
$model = trim($_POST['model']);
$rok = (int)$_POST['rok'];
$id_kategorii = (int)$_POST['id_kategorii'];
$cena = (float)$_POST['cena_za_dzien'];
$opis = trim($_POST['opis']);

$zdjecieNazwa = null;

if (isset($_FILES['zdjecie']) && $_FILES['zdjecie']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['zdjecie']['tmp_name'];
    $orig = basename($_FILES['zdjecie']['name']);
    $zdjecieNazwa = time() . "_" . $orig;
    move_uploaded_file($tmp, __DIR__ . "/uploads/" . $zdjecieNazwa);
}

$stmt = $pdo->prepare("
    INSERT INTO cars (marka, model, rok, id_kategorii, cena_za_dzien, zdjecie, opis)
    VALUES (:marka, :model, :rok, :id_kategorii, :cena, :zdjecie, :opis)
");

$stmt->execute([
    ':marka' => $marka,
    ':model' => $model,
    ':rok' => $rok,
    ':id_kategorii' => $id_kategorii,
    ':cena' => $cena,
    ':zdjecie' => $zdjecieNazwa,
    ':opis' => $opis
]);

header("Location: index.php");
exit;
