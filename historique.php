<?php 
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur CSRF : requête invalide.");
    }
}

require_once("bd.php");
$bdd = getBD();

// Sécurité : vérifier que le client est connecté
if(!isset($_SESSION['client'])){
    header("Location: connexion.php");
    exit;
}

$id_client = $_SESSION['client']['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Historique des commandes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="fefe">
    <h2>Historique de vos commandes</h2>

<?php
// Récupération des commandes du client
$sql = "SELECT 
            c.id_commande,
            c.id_art,
            a.nom,
            a.prix,
            c.quantite,
            c.envoi
        FROM commandes c
        JOIN articles a ON c.id_art = a.id_art
        WHERE c.id_client = :id_client
        ORDER BY c.id_commande DESC";

$stmt = $bdd->prepare($sql);
$stmt->execute(['id_client' => $id_client]);
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$commandes) {
    echo "<p>Aucune commande effectuée pour le moment.</p>";
    echo '<a href="index.php" class="btn-green">Retour</a>';
    exit;
}

echo "<table>";
echo "<tr>
    <th>ID</th>
    <th>Article</th>
    <th>Prix</th>
    <th>Quantité</th>
    <th>Total</th>
    <th>État</th>
    <th>Date</th>
</tr>
";

foreach ($commandes as $cmd) {
    $total = $cmd['prix'] * $cmd['quantite'];
    $etat = $cmd['envoi'] ? "Envoyée" : "En attente";

    echo "<tr>";
    echo "<td>" . (int)$cmd['id_commande'] . "</td>";
    echo "<td>" . (int)$cmd['id_art'] . "</td>";
    echo "<td>" . htmlspecialchars($cmd['nom']) . "</td>";
    echo "<td>" . number_format($cmd['prix'], 2, ',', ' ') . " €</td>";
    echo "<td>" . (int)$cmd['quantite'] . "</td>";
    echo "<td>" . number_format($total, 2, ',', ' ') . " €</td>";
    echo "<td>" . htmlspecialchars($etat) . "</td>";
   echo "<td>";
if(!$cmd['envoi']) {
    ?>
    <form action="marquer_envoye.php" method="post" style="display:inline;">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <input type="hidden" name="id_commande" value="<?php echo $cmd['id_commande']; ?>">
        <button type="submit" class="btn-green">Envoyer</button>
    </form>
    <?php
} else {
    echo "✔";
}
echo "</td>";


    echo "</tr>";
}

echo "</table>";

echo '<a href="index.php" class="btn-green">Retour à l’accueil</a>';
?>

</div>

</body>
</html>
