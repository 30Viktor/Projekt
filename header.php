<?php
$login = isset($_SESSION['login']) ? $_SESSION['login'] : 'Gość';
$isAdmin = !empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
?>
<header>
    <div class="header-content">
        <p>Witaj, <strong><?= htmlspecialchars($login) ?></strong>!</p>
        
        <nav class="main-nav">

            <!-- ZWYKŁE LINKI -->
            <a style="text-decoretion:none;" href="index.php">Lista samochodów</a>
            <a href="favourites.php">Ulubione</a>
            <a href="my_reviews.php">Moje recenzje</a>
            <a href="my_rentals.php">Moje wypożyczenia</a>

            <!-- ADMIN PANEL -->
            <?php if ($isAdmin): ?>
                <a href="insert_car.php">Dodaj samochód</a>
             
            <?php endif; ?>

            <!-- LOGOUT -->
            <a href="logout.php">Wyloguj</a>
        </nav>
    </div>
</header>
