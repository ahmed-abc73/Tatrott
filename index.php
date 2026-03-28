
	
<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur CSRF : requête invalide.");
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

<title>Tatrott</title>
</head>
<body>
	<div class="fefe">
	<header class="site-header">
    <div class="logo-container">
        <img src="logo.png" alt="Logo Tatrott" class="logo">
    </div>
</header>

		<?php
		
		require_once("bd.php"); // on importe la fonction
		$bdd = getBD(); // connexion
	
		
		// On récupère les articles
		$sql = "SELECT * FROM articles";
		$stmt = $bdd->query($sql);
		$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
		
		
		 ?>

	<table>
		<tr>
			<th>ID</th>
			<th>Modele</th>
			<th>Quantité</th>
			<th>Prix</th>
		</tr>
		
		<?php foreach ($articles as $art): ?>
                <tr>
                    <td>#<?= $art['id_art'] ?></td>
                    <td><a href="articles/article.php?id_art=<?php echo $art['id_art'] ?>">
                <?php echo ($art['nom']); ?>
					</a></td>
                    <td><?= $art['quantite'] ?></td>
                    <td><?= $art['prix'] ?> €</td>
                </tr>
            <?php endforeach; ?>
	</table>
		
	<?php 
	
	if(!isset($_SESSION['client'])): ?>
		<div class="actions">
			<a href="nouveauClient.php" class="btn-green">Nouveau Client</a>
			<a href="connexion.php" class="btn-green">Se connecter</a>
			
		</div>
	<?php else : 
		$client = $_SESSION['client'];
	?>
		<div class="actions" style="justify-content:center; flex-direction:column; align-items:center;">
            <p> Bonjour <?=($client['prenom']) . " " . ($client['nom']); ?> !</p>
            
			<a href="panier.php" class="btn-green">panier</a>
			<a href="historique.php" class="btn-green">Historique des commandes</a>
			<a href="deconnexion.php" class="btn-green" style="background: linear-gradient(90deg, #ff4d4d, #cc0000);">
               				Se déconnecter
            </a>
			

        </div>
	<?php endif; ?>
	
	
    <div class="footer-links">
        <a href="contact.html">Contact</a>
        <a href="mentions-legales.html">Mentions légales</a>
    </div>
</div>

	<footer>
		© 2025 Tatrott
	</footer>
	
	</div>
		<?php
if (isset($_SESSION['client'])) {
  include(__DIR__ . "/chat/chatbox.php");
}
?>

</body>
</html>
