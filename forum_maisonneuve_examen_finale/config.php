<link rel="stylesheet" href="style.css">

<?php
try {
    $connexion = new PDO("mysql:host=127.0.0.1;port=3307;dbname=forum_maisonneuve;charset=utf8", "root", "");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "<p>Erreur de connexion à la base de données.</p>";
}
?>
