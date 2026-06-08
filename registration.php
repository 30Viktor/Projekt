<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $haslo = $_POST['haslo'] ?? '';
    $email = trim($_POST['email'] ?? '');

    if ($login === '' || $haslo === '' || $email === '') {
        echo "Wszystkie pola są wymagane.";
        exit;
    }

    $hash = password_hash($haslo, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("
            INSERT INTO users (login, haslo, email)
            VALUES (:login, :haslo, :email)
        ");
        $stmt->execute([
            ':login' => $login,
            ':haslo' => $hash,
            ':email' => $email
        ]);
        echo "Konto utworzone. <a href='login.php'>Logowanie</a>";
    } catch (PDOException $e) {
        echo "Login zajęty. <a href='registration.php'>Spróbuj ponownie</a>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Rejestracja</title>
   <link rel="stylesheet" href="reset.css">
<link rel="stylesheet" href="bootstrap.css">
<link rel="stylesheet" href="styles/style.css"></head>
<body>

<div class="auth-container">
    <h1>Rejestracja</h1>

    <form method="post">
        <label>Login:</label>
        <input type="text" name="login" required>

        <label>Hasło:</label>
        <input type="password" name="haslo" required>

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <button type="submit">Zarejestruj</button>
    </form>

    <p style="margin-top:15px;">
        <a href="login.php">Masz już konto? Zaloguj się</a>
    </p>
</div>

</body>

</html>
