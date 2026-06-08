<?php
require 'admin_guard.php';
require 'db.php';

$katStmt = $pdo->query("SELECT id, nazwa FROM categories ORDER BY nazwa");
$kategorie = $katStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dodaj samochód</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<?php require 'header.php'; ?>

<div class="container">
<h1>Dodaj samochód</h1>

<form action="insert_car_action.php" method="post" enctype="multipart/form-data">

    <label>Marka:
        <input type="text" name="marka" required>
    </label>

    <label>Model:
        <input type="text" name="model" required>
    </label>

    <label>Rok:
        <input type="number" name="rok" required>
    </label>

    <label>Kategoria:
        <select name="id_kategorii" required>
            <?php foreach ($kategorie as $k): ?>
                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nazwa']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Cena za dzień:
        <input type="number" name="cena_za_dzien" step="0.01" required>
    </label>

    <label>Zdjęcie:
        <input type="file" name="zdjecie">
    </label>

    <label>Opis:
        <textarea name="opis" rows="5"></textarea>
    </label>

    <button type="submit">Dodaj samochód</button>
</form>
</div>

</body>
</html>
