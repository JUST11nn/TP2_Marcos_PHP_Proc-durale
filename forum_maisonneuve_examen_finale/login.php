<link rel="stylesheet" href="style.css">
<form action="login.php" method="post">
    Nom d'utilisateur: <input type="text" name="nom_utilisateur" required><br>
    Mot de passe: <input type="password" name="mot_de_passe" required><br>
    <input type="submit" value="Se connecter">
</form>

<?php
session_start();
require_once('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_utilisateur = $_POST['nom_utilisateur'];
    $mot_de_passe = $_POST['mot_de_passe'];

    try {
        $sql = "SELECT * FROM utilisateurs WHERE nom_utilisateur = ?";
        $stmt = $connexion->prepare($sql);
        $stmt->execute([$nom_utilisateur]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
            $_SESSION['utilisateur'] = $utilisateur['nom_utilisateur'];
            header("Location: secret.php");
            exit();
        } else {
            echo " Nom d'utilisateur ou mot de passe incorrect.";
        }
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>
