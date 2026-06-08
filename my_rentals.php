<?php
require 'session.php';
require 'db.php';

$id_user = (int)$_SESSION['id'];

$stmt = $pdo->prepare("
    SELECT r.*, c.marka, c.model
    FROM rentals r
    JOIN cars c ON r.id_car = c.id
    WHERE r.id_user = :id_user
    ORDER BY r.data_od DESC
");
$stmt->execute([':id_user' => $id_user]);
$rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Moje wypożyczenia</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
<?php require 'header.php'; ?>

<h1>Moje wypożyczenia</h1>

<?php if (!$rentals): ?>
    <p>Nie masz żadnych wypożyczeń.</p>
<?php else: ?>
    <?php foreach ($rentals as $r): ?>
        <div class="recenzja">
            <p><strong><?= htmlspecialchars($r['marka'] . " " . $r['model']) ?></strong></p>
            <p>Od: <?= htmlspecialchars($r['data_od']) ?> do: <?= htmlspecialchars($r['data_do']) ?></p>
            <p>Status: <?= htmlspecialchars($r['status']) ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p><a href="index.php">← Powrót</a></p>
</body>
</html>
