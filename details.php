<?php
require 'session.php';
require 'db.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    echo "Nieprawidłowe ID.";
    exit;
}

$id = (int)$_GET['id'];

// Pobranie auta
$stmt = $pdo->prepare("
    SELECT c.*, cat.nazwa AS kategoria
    FROM cars c
    JOIN categories cat ON c.id_kategorii = cat.id
    WHERE c.id = :id
");
$stmt->execute([':id' => $id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    echo "Samochód nie istnieje.";
    exit;
}

// Średnia ocen
$avgStmt = $pdo->prepare("SELECT AVG(ocena) AS avg_ocena, COUNT(*) AS ile FROM reviews WHERE id_car = ?");
$avgStmt->execute([$id]);
$rating = $avgStmt->fetch(PDO::FETCH_ASSOC);

// Ulubione
$stmtFav = $pdo->prepare("SELECT id FROM favourites WHERE id_car = ? AND id_user = ?");
$stmtFav->execute([$car['id'], $_SESSION['id'] ?? 0]);
$liked = $stmtFav->fetch();

$isAdmin = !empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($car['marka'] . " " . $car['model']) ?></title>
    <link rel="stylesheet" href="reset.css">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<?php require 'header.php'; ?>

<div class="container">

<h1><?= htmlspecialchars($car['marka'] . " " . $car['model']) ?></h1>

<?php if ($isAdmin): ?>
<p style="text-align:right;">
    <a href="edit_car.php?id=<?= $car['id'] ?>">✏️ Edytuj</a>
    <a href="delete_car.php?id=<?= $car['id'] ?>" onclick="return confirm('Usunąć samochód?')">🗑 Usuń</a>
</p>
<?php endif; ?>

<div class="details-layout">

    <?php if (!empty($car['zdjecie'])): ?>
    <div class="poster">
        <img src="uploads/<?= htmlspecialchars($car['zdjecie']) ?>" alt="">
    </div>
    <?php endif; ?>

    <div class="info">

        <table class="info-table">
            <tr><th>Marka</th><td><?= htmlspecialchars($car['marka']) ?></td></tr>
            <tr><th>Model</th><td><?= htmlspecialchars($car['model']) ?></td></tr>
            <tr><th>Rok</th><td><?= (int)$car['rok'] ?></td></tr>
            <tr><th>Kategoria</th><td>
                <a href="index.php?id_kategorii=<?= (int)$car['id_kategorii'] ?>">
                    <?= htmlspecialchars($car['kategoria']) ?>
                </a>
            </td></tr>
            <tr><th>Cena za dzień</th><td><strong><?= htmlspecialchars($car['cena_za_dzien']) ?> zł</strong></td></tr>
        </table>

        <h2>Opis</h2>
        <p><?= nl2br(htmlspecialchars($car['opis'])) ?></p>

        <h2>Ulubione</h2>
        <button class="fav-toggle" data-car-id="<?= $car['id'] ?>">
            <?= $liked ? '❤ Usuń z ulubionych' : '🤍 Dodaj do ulubionych' ?>
        </button>

        <h2>Wypożycz samochód</h2>
        <form method="post" action="rent_car.php">
            <input type="hidden" name="id_car" value="<?= $car['id'] ?>">
            <label>Data od:<br><input type="date" name="data_od" required></label><br>
            <label>Data do:<br><input type="date" name="data_do" required></label><br><br>
            <button type="submit">Wypożycz</button>
        </form>

    </div>
</div>

<!-- ================= ŚREDNIA OCEN ================= -->
<h2>Średnia ocen</h2>
<?php
if ($rating['ile'] > 0) {
    $avg = round($rating['avg_ocena'], 1);
    echo "<p>{$avg} / 5</p>";

    echo "<p>";
    for ($i = 1; $i <= 5; $i++) {
        echo $i <= round($rating['avg_ocena']) ? "★" : "☆";
    }
    echo "</p>";
} else {
    echo "<p>Brak ocen</p>";
}
?>

<!-- ================= DODAWANIE RECENZJI ================= -->
<h2>Dodaj recenzję</h2>

<form method="post" action="insert_review.php">
    <input type="hidden" name="id_car" value="<?= $car['id'] ?>">

    <label>Ocena:</label>
    <div class="stars">
        <input type="radio" name="ocena" value="5" id="star5" checked><label for="star5">★</label>
        <input type="radio" name="ocena" value="4" id="star4"><label for="star4">★</label>
        <input type="radio" name="ocena" value="3" id="star3"><label for="star3">★</label>
        <input type="radio" name="ocena" value="2" id="star2"><label for="star2">★</label>
        <input type="radio" name="ocena" value="1" id="star1"><label for="star1">★</label>
    </div>

    <label>Treść recenzji:</label>
    <textarea name="tresc" rows="5" required></textarea>

    <button type="submit">Dodaj recenzję</button>
</form>

<!-- ================= LISTA RECENZJI ================= -->
<h2>Recenzje</h2>

<?php
$revStmt = $pdo->prepare("
    SELECT *
    FROM reviews
    WHERE id_car = ?
    ORDER BY data_dodania DESC
");
$revStmt->execute([$id]);
$recenzje = $revStmt->fetchAll(PDO::FETCH_ASSOC);

if (!$recenzje) {
    echo "<p>Brak recenzji.</p>";
} else {
    foreach ($recenzje as $r) {
        echo '<div class="recenzja">';
        echo '<strong>' . htmlspecialchars($r['nick']) . '</strong> ';
        echo '(' . (int)$r['ocena'] . '/5)<br>';
        echo '<small>' . htmlspecialchars($r['data_dodania']) . '</small>';
        echo '<p>' . nl2br(htmlspecialchars($r['tresc'])) . '</p>';
        echo '</div>';
    }
}
?>

<p><a href="index.php">← Powrót</a></p>

</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="scripts/app.js"></script>

</body>
</html>
