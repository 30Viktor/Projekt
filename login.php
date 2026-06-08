<?php
require 'db.php';
session_start();

$blad = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $haslo = $_POST['haslo'] ?? '';

    if ($login === '' || $haslo === '') {
        $blad = "Podaj login i hasło.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = :login");
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($haslo, $user['haslo'])) {
            $_SESSION['login'] = $user['login'];
            $_SESSION['id'] = $user['id'];
            $_SESSION['is_admin'] = (int)$user['is_admin'];
            header("Location: index.php");
            exit;
        } else {
            $blad = "Błędny login lub hasło.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
       <link rel="stylesheet" href="reset.css">
<link rel="stylesheet" href="bootstrap.css">
<link rel="stylesheet" href="styles/style.css">
</head>
<body>

<div class="auth-container">
    <h1>Logowanie</h1>

    <?php if (!empty($blad)): ?>
        <p style="color:#ff4444; margin-bottom:15px;"><?= htmlspecialchars($blad) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Login:</label>
        <input type="text" name="login" required>

        <label>Hasło:</label>
        <input type="password" name="haslo" required>

        <button type="submit">Zaloguj się</button>
    </form>

    <p style="margin-top:15px;">
        <a href="registration.php">Nie masz konta? Zarejestruj się</a>
    </p>
</div>

</body>

</html>
