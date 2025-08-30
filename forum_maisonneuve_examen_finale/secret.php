<link rel="stylesheet" href="style.css">
<?php
session_start(); 

if (!isset($_SESSION['utilisateur'])) {
    header("Location: login.php");
    exit();
}

require_once('config.php'); 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page secrète</title>
</head>
<body>
    <h2>Bienvenue sur la page secrète, <?php echo $_SESSION['utilisateur']; ?> !</h2>
<p>Contenu réservé aux membres connectés.</p>

<p><a href="forum.php">➡️ Accéder au forum</a></p>

<a href="logout.php">Se déconnecter</a>

</body>
</html>
