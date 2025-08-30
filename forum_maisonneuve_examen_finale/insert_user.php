<link rel="stylesheet" href="style.css">
<form action="insert_user.php" method="post">
    Nom: <input type="text" name="nom" required><br>
    Nom d'utilisateur: <input type="text" name="nom_utilisateur" required><br>
    Mot de passe: <input type="password" name="mot_de_passe" required><br>
    Date de naissance: <input type="date" name="date_naissance"><br>
    <input type="submit" value="Créer le compte">
</form>

<?php
require_once('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $nom_utilisateur = $_POST['nom_utilisateur'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $date_naissance = $_POST['date_naissance'];

    
    $mot_de_passe = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO utilisateurs (nom, nom_utilisateur, mot_de_passe, date_naissance) 
                VALUES (?, ?, ?, ?)";
        $stmt = $connexion->prepare($sql);
        $stmt->execute([$nom, $nom_utilisateur, $mot_de_passe, $date_naissance]);
        echo " Compte créé avec succès !";
    } catch (PDOException $e) {
        echo " Erreur lors de l'insertion : " . $e->getMessage();
    }
}
?>
