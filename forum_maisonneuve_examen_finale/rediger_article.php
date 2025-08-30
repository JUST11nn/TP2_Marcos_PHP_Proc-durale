<link rel="stylesheet" href="style.css">
<?php
session_start();
require_once('config.php');
if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $contenu = $_POST['contenu'];
    $utilisateur_id = $_SESSION['utilisateur_id'];

    $sql = "INSERT INTO articles (titre, contenu, utilisateur_id) VALUES (?, ?, ?)";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([$titre, $contenu, $utilisateur_id]);
    header("Location: forum.php");
    exit();
}
?>

<h2>Rédiger un article</h2>
<form method="post">
    Titre: <input type="text" name="titre" required><br><br>
    Contenu:<br><textarea name="contenu" rows="5" cols="50" required></textarea><br><br>
    <input type="submit" value="Publier">
</form>
