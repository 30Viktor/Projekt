<?php
require 'session.php';
require 'db.php';

$id_user = (int)$_SESSION['id'];

$stmt = $pdo->prepare("
    SELECT c.id, c.marka, c.model, c.rok, c.zdjecie, cat.nazwa AS kategoria
    FROM cars c
    JOIN favourites f ON c.id = f.id_car
    JOIN categories cat ON c.id_kategorii = cat.id
    WHERE f.id_user = ?
    ORDER BY c.marka
");
$stmt->execute([$id_user]);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang='pl'>
<head>
    <meta charset='UTF-8'>
    <title>Ulubione samochody</title>
    <link rel='stylesheet' href='styles/style.css'>
</head>
<body>

<?php require 'header.php'; ?>

<div class="container">
    <h1>Ulubione samochody</h1>

    <?php if (!$cars): ?>
        <p>Nie masz jeszcze żadnych ulubionych samochodów.</p>
    <?php else: ?>
        <?php foreach ($cars as $car): ?>
            <div class="recenzja">
                <h3>
                    <a href="details.php?id=<?= $car['id'] ?>">
                        <?= htmlspecialchars($car['marka'] . " " . $car['model']) ?>
                    </a>
                </h3>
                <p><?= htmlspecialchars($car['kategoria']) ?> • <?= (int)$car['rok'] ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="index.php">← Powrót</a></p>
</div>

</body>
</html>