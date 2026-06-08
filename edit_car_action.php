<?php
require 'admin_guard.php';
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$marka = trim($_POST['marka'] ?? '');
$model = trim($_POST['model'] ?? '');
$rok = (int)($_POST['rok'] ?? 0);
$id_kategorii = (int)($_POST['id_kategorii'] ?? 0);
$cena = (float)($_POST['cena_za_dzien'] ?? 0);
$opis = trim($_POST['opis'] ?? '');
$stareZdjecie = $_POST['stare_zdjecie'] ?? null;

if ($id === 0 || $marka === '' || $model === '' || $rok === 0) {
    echo "Brak wymaganych danych.";
    exit;
}

$zdjecieNazwa = $stareZdjecie;

// Jeśli dodano nowe zdjęcie
if (isset($_FILES['zdjecie']) && $_FILES['zdjecie']['error'] === UPLOAD_ERR_OK) {

    // Usuń stare zdjęcie
    if ($stareZdjecie && file_exists(__DIR__ . "/uploads/" . $stareZdjecie)) {
        unlink(__DIR__ . "/uploads/" . $stareZdjecie);
    }

    $tmp = $_FILES['zdjecie']['tmp_name'];
    $origName = basename($_FILES['zdjecie']['name']);
    $zdjecieNazwa = time() . "_" . $origName;

    move_uploaded_file($tmp, __DIR__ . "/uploads/" . $zdjecieNazwa);
}

$stmt = $pdo->prepare("
    UPDATE cars
    SET marka = :marka,
        model = :model,
        rok = :rok,
        id_kategorii = :id_kategorii,
        cena_za_dzien = :cena,
        zdjecie = :zdjecie,
        opis = :opis
    WHERE id = :id
");

$stmt->execute([
    ':marka' => $marka,
    ':model' => $model,
    ':rok' => $rok,
    ':id_kategorii' => $id_kategorii,
    ':cena' => $cena,
    ':zdjecie' => $zdjecieNazwa,
    ':opis' => $opis,
    ':id' => $id
]);

header("Location: details.php?id=" . $id);
exit;
