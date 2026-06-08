<?php
require 'session.php';
require 'db.php';

$login = $_SESSION['login'];

$stmt = $pdo->prepare("
    SELECT r.id, r.id_car, r.ocena, r.tresc, r.data_dodania,
           c.marka, c.model
    FROM reviews r
    JOIN cars c ON r.id_car = c.id
    WHERE r.nick = :nick
    ORDER BY r.data_dodania DESC
");
$stmt->execute([':nick' => $login]);
$recenzje = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang='pl'>
<head>
    <meta charset='UTF-8'>
    <title>Moje recenzje</title>
      <link rel="stylesheet" href="reset.css">
<link rel="stylesheet" href="bootstrap.css">
<link rel="stylesheet" href="styles/style.css">
</head>
<body>

<?php require 'header.php'; ?>

<div class="container">
    <h1>Moje recenzje</h1>

    <?php if (!$recenzje): ?>
        <p>Nie dodałeś jeszcze żadnych recenzji.</p>
    <?php else: ?>
        <?php foreach ($recenzje as $r): ?>
            <div class="recenzja">
                <p>
                    <strong>
                        <a href="details.php?id=<?= $r['id_car'] ?>">
                            <?= htmlspecialchars($r['marka'] . " " . $r['model']) ?>
                        </a>
                    </strong>
                    — ocena: <?= (int)$r['ocena'] ?>/5
                </p>
                <p><small><?= htmlspecialchars($r['data_dodania']) ?></small></p>
                <p><?= nl2br(htmlspecialchars($r['tresc'])) ?></p>

                <button class="delete-review" data-review-id="<?= $r['id'] ?>">
                    🗑 Usuń recenzję
                </button>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="index.php">← Powrót</a></p>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="scripts/app.js"></script>

</body>
</html>
