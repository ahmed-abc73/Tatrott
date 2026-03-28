<?php 
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur CSRF : requête invalide.");
    }
}

require_once('bd.php');
$bdd=getBD();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Votre panier</title>
</head>
<body>
<div class="fefe">
    <h2>Votre commande</h2>

<?php
if(!isset($_SESSION['client'])){
    header('location:connexion.php');
    exit;
}
if(empty($_SESSION['panier'])){
    echo'le panier est vide';
    echo'<a href="index.php" class="btn-green">Retour</a>';
    exit;
}

$client = $_SESSION['client'];
$panier = $_SESSION['panier'];

$ids=array_keys($_SESSION['panier']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$sql="SELECT id_art, nom, prix FROM articles WHERE id_art IN ($placeholders)";
$stmt=$bdd->prepare($sql);
$stmt->execute($ids);
$articles=$stmt->fetchAll(PDO::FETCH_ASSOC);



echo "<table>";
echo "<tr><th>ID</th><th>Nom</th><th>Prix unitaire (€)</th><th>Quantité</th><th>Total (€)</th></tr>";

$totalcommande=0;

foreach($articles as $art){
    $id=$art['id_art'];
    $quantite=$_SESSION['panier'][$id]['quantite'];
    $prix=$art['prix'];
    $total = $quantite * $prix;
    $totalcommande += $total;


        echo "<tr>";
        echo "<td>$id</td>";
        echo "<td>" . htmlspecialchars($art['nom']) . "</td>";
        echo "<td>" . number_format($prix, 2, ',', ' ') . "</td>";
        echo "<td>$quantite</td>";
        echo "<td>" . number_format($total, 2, ',', ' ') . "</td>";
        echo "</tr>";
    }

    echo "<tr><th colspan='4'>Montant total</th><th>" . number_format($totalcommande, 2, ',', ' ') . " €</th></tr>";
    echo "</table>";

    echo "<p>La commande sera expédiée à l’adresse suivante :</p>";
    echo "<p><strong>" . htmlspecialchars($client['nom']) . " " . htmlspecialchars($client['prenom']) . "</strong><br>";
    echo htmlspecialchars($client['adresse']) . "</p>";

    echo '<a href="acheter.php" class="btn-green">Valider la commande</a>';
    echo '<a href="index.php" class="btn-green">Retour à l’accueil</a>';


?>

</div>
</body>
</html>