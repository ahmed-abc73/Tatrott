<?php 
session_start();

// Génération d’un token CSRF si pas déjà créé
if(!isset($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once('bd.php');
$bdd = getBD();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Votre panier</title>
</head>
<body>
<div class="fefe">
<h2>Votre panier</h2>

<?php
// Panier vide
if (empty($_SESSION['panier'])) {
    echo "<p>Votre panier ne contient aucun article.</p>";
    echo '<p><a href="index.php" class="btn-green"> Retour</a></p>';
    exit;
}

// Récupère les articles + stock réel
$ids = array_keys($_SESSION['panier']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$sql = "SELECT id_art, nom, prix, quantite FROM articles WHERE id_art IN ($placeholders)";
$stmt = $bdd->prepare($sql);
$stmt->execute($ids);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table>";
echo "<tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prix unitaire (€)</th>
        <th>Quantité</th>
        <th>Total (€)</th>
      </tr>";

$totalCommande = 0;
$erreurStock = false;

foreach ($articles as $art) {

    $id = $art['id_art'];
    $prix = $art['prix'];
    $stock = (int)$art['quantite']; // stock réel
    $qtePanier = (int)$_SESSION['panier'][$id]['quantite'];

    // Vérification stock
    if ($qtePanier > $stock) {
        echo "<p style='color:red'>
              Stock insuffisant pour <strong>".htmlspecialchars($art['nom'])."</strong>
              (stock : $stock)
              </p>";
        $erreurStock = true;
    }

    $total = $prix * $qtePanier;
    $totalCommande += $total;

    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td>".htmlspecialchars($art['nom'])."</td>";
    echo "<td>".number_format($prix, 2, ',', ' ')."</td>";
    echo "<td>$qtePanier</td>";
    echo "<td>".number_format($total, 2, ',', ' ')."</td>";
    echo "</tr>";
}

echo "<tr>
        <th colspan='4'>Montant total</th>
        <th>".number_format($totalCommande, 2, ',', ' ')." €</th>
      </tr>";
echo "</table>";

// Boutons
echo '<p><a href="index.php" class="btn-green">← Retour</a></p>';

// Bloquer Stripe si stock insuffisant
if (!$erreurStock) {
    echo '<p><a href="checkout.php" class="btn-green">Payer avec Stripe</a></p>';
} else {
    echo "<p style='color:red'>Veuillez corriger votre panier avant de payer.</p>";
}
?>

</div>
</body>
</html>
