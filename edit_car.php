<?php
require 'admin_guard.php';
require 'db.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    echo "Brak ID samochodu.";
    exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = :id");
$stmt->execute([':id' => $id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    echo "Samochód nie istnieje.";
    exit;
}

$katStmt = $pdo->query("SELECT id, nazwa FROM categories ORDER BY nazwa");
$kategorie = $katStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Edytuj samochód</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<?php require 'header.php'; ?>

<div class="container">
    <h1>Edytuj samochód</h1>

    <form action="edit_car_action.php" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $car['id'] ?>">
        <input type="hidden" name="stare_zdjecie" value="<?= htmlspecialchars($car['zdjecie']) ?>">

        <label>Marka:
            <input type="text" name="marka" value="<?= htmlspecialchars($car['marka']) ?>" required>
        </label>

        <label>Model:
            <input type="text" name="model" value="<?= htmlspecialchars($car['model']) ?>" required>
        </label>

        <label>Rok:
            <input type="number" name="rok" value="<?= (int)$car['rok'] ?>" required>
        </label>

        <label>Kategoria:
            <select name="id_kategorii" required>
                <?php foreach ($kategorie as $k): ?>
                    <option value="<?= $k['id'] ?>" <?= $k['id'] == $car['id_kategorii'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nazwa']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Cena za dzień (zł):
            <input type="number" name="cena_za_dzien" step="0.01" value="<?= htmlspecialchars($car['cena_za_dzien']) ?>" required>
        </label>

        <label>Opis:
            <textarea name="opis" rows="6"><?= htmlspecialchars($car['opis']) ?></textarea>
        </label>

        <p>Aktualne zdjęcie:</p>
        <?php if (!empty($car['zdjecie'])): ?>
            <img src="uploads/<?= htmlspecialchars($car['zdjecie']) ?>" style="max-width:300px; margin-bottom:10px;">
        <?php else: ?>
            <p>Brak zdjęcia</p>
        <?php endif; ?>

        <label>Nowe zdjęcie (opcjonalnie):
            <input type="file" name="zdjecie">
        </label>

        <button type="submit">Zapisz zmiany</button>
    </form>
</div>

</body>
</html>
