<link rel="stylesheet" href="style.css">
<?php
session_start();
require_once('config.php');

// Soumission d’un nouvel article
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION['utilisateur_id'])) {
    $titre = $_POST['titre'];
    $contenu = $_POST['contenu'];
    $utilisateur_id = $_SESSION['utilisateur_id'];

    $sql = "INSERT INTO articles (titre, contenu, utilisateur_id) VALUES (?, ?, ?)";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([$titre, $contenu, $utilisateur_id]);
}

// Charger tous les articles
$sql = "SELECT a.*, u.nom_utilisateur FROM articles a JOIN utilisateurs u ON a.utilisateur_id = u.id ORDER BY date_creation DESC";
$stmt = $connexion->prepare($sql);
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2> Forum - Liste des articles</h2>

<?php if (isset($_SESSION['utilisateur'])): ?>
    <p>Connecté en tant que <strong><?= htmlspecialchars($_SESSION['utilisateur']) ?></strong> |
        <a href="logout.php">Se déconnecter</a></p>

    <h3> Rédiger un nouvel article</h3>
    <form method="post">
        Titre: <input type="text" name="titre" required><br><br>
        Contenu:<br>
        <textarea name="contenu" rows="5" cols="50" required></textarea><br><br>
        <input type="submit" value="Publier">
    </form>
<?php else: ?>
    <p><a href="login.php">Se connecter</a> pour publier un article.</p>
<?php endif; ?>

<hr>

<h3> Articles publiés :</h3>

<?php foreach ($articles as $article): ?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <h4><?= htmlspecialchars($article['titre']) ?></h4>
        <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
        <small>Par <?= htmlspecialchars($article['nom_utilisateur']) ?> le <?= $article['date_creation'] ?></small><br>

        <?php if (isset($_SESSION['utilisateur_id']) && $_SESSION['utilisateur_id'] == $article['utilisateur_id']): ?>
            <a href="modifier_article.php?id=<?= $article['id'] ?>"> Modifier</a> |
            <a href="supprimer_article.php?id=<?= $article['id'] ?>" onclick="return confirm('Supprimer cet article ?')">🗑️ Supprimer</a>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
