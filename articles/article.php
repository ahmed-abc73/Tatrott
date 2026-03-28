
<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur CSRF : requête invalide.");
    }
}

	// On inclut la fonction de connexion à la BD
	require_once("../bd.php");

	// Vérifie que l'ID est bien passé dans l'URL
	if (!isset($_GET['id_art'])) {
		die("Aucun article spécifié.");
	}

	$id = (int) $_GET['id_art'];

	// Connexion
	$bdd = getBD();

	// Préparer et exécuter la requête
	$stmt = $bdd->prepare("SELECT * FROM Articles WHERE id_art = ?");
	$stmt->execute([$id]);
	$article = $stmt->fetch(PDO::FETCH_ASSOC);

	// Vérifie si l'article existe
	if (!$article) {
		die("Article introuvable !");
	}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo ($article['nom']); ?> - Tatrott</title>
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">

</head>
<body>
    <div class="hehe">
        <header>
            <h1>Trottinette électrique <span class="hihi"><?php echo ($article['nom']); ?></span></h1>
            <p><i>choppe ta meilleure trottinette</i></p>
        </header>

        <section class="pro">
    <img src="../<?php echo ($article['url_photo']); ?>" alt="Photo de la trottinette" class="article-img">
 
         
         
    <div class="details">
        <h3>Caractéristiques :</h3>
        <ul>
            <li><strong>Quantité :</strong> <?php echo (int) $article['quantite']; ?></li>
            <li><strong>Prix :</strong> <?php echo number_format($article['prix'], 2, ',', ' '); ?> €</li>
            <li><strong>Description :</strong> <?php echo ($article['description']); ?></li>
        </ul>
    </div>
</section>

<?php if (isset($_SESSION['client'])): ?>
    <form action="ajouter.php" method="post" class="form-inscription" style="max-width:400px; margin:auto;">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">    
        <input type="hidden" name="id_art" value="<?php echo ($article['id_art']); ?>">
        <label>Nombre d’exemplaires :
            <input type="number" name="quantite" class="input-text" min="1" max="<?php echo (int)$article['quantite']; ?>" value="1" required>
        </label><br>

        <input type="submit" class="btn-submit" value=" Ajouter à votre panier">
    </form>
<?php endif; ?>



        <footer>
            <p><a href="../index.php">Retour</a></p>
        </footer>
    </div>
</body>
</html>
