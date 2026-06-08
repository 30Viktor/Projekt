<?php
require 'session.php';

if (empty($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    echo "Brak uprawnień.";
    exit;
}
?>
