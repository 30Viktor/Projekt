<?php
require "session.php";
require "db.php";

$fraza = trim($_GET["fraza"] ?? "");

if (strlen($fraza) < 2) {
    exit;
}

$stmt = $pdo->prepare("
    SELECT c.id, c.marka, c.model, cat.nazwa AS kategoria
    FROM cars c
    JOIN categories cat ON c.id_kategorii = cat.id
    WHERE c.marka LIKE ? OR c.model LIKE ?
    ORDER BY c.marka
    LIMIT 15
");
$stmt->execute(["%$fraza%", "%$fraza%"]);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$cars) {
    echo "<p>Brak wyników dla <strong>" . htmlspecialchars($fraza) . "</strong></p>";
} else {
    echo "<h3>Wyniki wyszukiwania:</h3>";
    foreach ($cars as $car) {
        echo "<p>
            <a href='details.php?id={$car['id']}'>
                <strong>" . htmlspecialchars($car['marka'] . " " . $car['model']) . "</strong>
            </a> — " . htmlspecialchars($car['kategoria']) . "
        </p>";
    }
}
