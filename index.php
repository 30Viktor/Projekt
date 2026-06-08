<?php
require 'session.php';
require 'db.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista samochodów</title>

    <link rel="stylesheet" href="reset.css">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<?php require 'header.php'; ?>

<div class="container">

<h1>Lista samochodów</h1>

<!-- ========================= FILTRY ========================= -->
<form method="get" class="filters">

    <label>Kategoria:</label>
    <select name="kategoria">
        <option value="">Wszystkie</option>
        <option value="Elektryczne">Elektryczne</option>
        <option value="Hypercar">Hypercar</option>
        <option value="Sedan">Sedan</option>
        <option value="Sportowe">Sportowe</option>
        <option value="SUV">SUV</option>
    </select>

    <label>Cena max (zł/dzień):</label>
    <input type="number" name="cena_max" min="0">

    <label>Rok od:</label>
    <input type="number" name="rok_od" min="1980" max="2100">

    <label>Sortowanie:</label>
    <select name="sort">
        <option value="">Domyślne</option>
        <option value="cena_asc">Cena rosnąco</option>
        <option value="cena_desc">Cena malejąco</option>
        <option value="rok_desc">Najnowsze</option>
        <option value="rok_asc">Najstarsze</option>
    </select>

    <button type="submit">Filtruj</button>
</form>

<!-- ========================= KATEGORIE LINKI ========================= -->
<?php
$katStmt = $pdo->query("SELECT id, nazwa FROM categories ORDER BY nazwa");
echo '<p><a href="index.php">Wszystkie</a>';
while ($k = $katStmt->fetch(PDO::FETCH_ASSOC)) {
    echo ' | <a href="index.php?id_kategorii=' . (int)$k['id'] . '">' . htmlspecialchars($k['nazwa']) . '</a>';
}
echo '</p>';
?>

<!-- ========================= WYSZUKIWARKA ========================= -->
<input type="text" id="search" placeholder="Szukaj samochodu..." style="width:100%;padding:10px;margin-bottom:15px;">
<div id="wyniki-szukania"></div>

<?php
// ========================= GŁÓWNE ZAPYTANIE =========================

$sql = "SELECT c.id, c.marka, c.model, c.rok, c.zdjecie, c.cena_za_dzien, k.nazwa AS kategoria
        FROM cars c
        JOIN categories k ON c.id_kategorii = k.id
        WHERE 1=1";

$params = [];

// filtr: kategoria z formularza
if (!empty($_GET['kategoria'])) {
    $sql .= " AND k.nazwa = ?";
    $params[] = $_GET['kategoria'];
}

// filtr: kategoria z linków
if (isset($_GET['id_kategorii']) && ctype_digit($_GET['id_kategorii'])) {
    $sql .= " AND c.id_kategorii = ?";
    $params[] = (int)$_GET['id_kategorii'];
}

// filtr: cena max
if (!empty($_GET['cena_max'])) {
    $sql .= " AND c.cena_za_dzien <= ?";
    $params[] = (float)$_GET['cena_max'];
}

// filtr: rok od
if (!empty($_GET['rok_od'])) {
    $sql .= " AND c.rok >= ?";
    $params[] = (int)$_GET['rok_od'];
}

// filtr: wyszukiwarka
if (!empty($_GET['fraza'])) {
    $sql .= " AND (c.marka LIKE ? OR c.model LIKE ?)";
    $params[] = '%' . $_GET['fraza'] . '%';
    $params[] = '%' . $_GET['fraza'] . '%';
}

// sortowanie
if (!empty($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'cena_asc':
            $sql .= " ORDER BY c.cena_za_dzien ASC";
            break;
        case 'cena_desc':
            $sql .= " ORDER BY c.cena_za_dzien DESC";
            break;
        case 'rok_desc':
            $sql .= " ORDER BY c.rok DESC";
            break;
        case 'rok_asc':
            $sql .= " ORDER BY c.rok ASC";
            break;
    }
} else {
    $sql .= " ORDER BY c.id DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- ========================= LISTA AUT ========================= -->
<div class="film-grid">
<?php
if (!$cars) {
    echo "<p>Brak samochodów.</p>";
} else {
    foreach ($cars as $car):
?>
    <a href="details.php?id=<?= (int)$car['id'] ?>" class="film-card-link">
        <div class="film-card">
            <?php if (!empty($car['zdjecie'])): ?>
                <img src="uploads/<?= htmlspecialchars($car['zdjecie']) ?>" alt="">
            <?php else: ?>
                <img src="https://via.placeholder.com/280x160/333/fff?text=Brak" alt="">
            <?php endif; ?>

            <div class="film-card-content">
                <h3><?= htmlspecialchars($car['marka'] . " " . $car['model']) ?></h3>
                <p><?= htmlspecialchars($car['kategoria']) ?> • <?= (int)$car['rok'] ?></p>
                <p>Cena: <strong><?= htmlspecialchars($car['cena_za_dzien']) ?> zł/dzień</strong></p>
            </div>
        </div>
    </a>
<?php
    endforeach;
}
?>
</div>

</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="scripts/app.js"></script>

</body>
</html>
