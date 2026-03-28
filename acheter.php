<?php
session_start();

require_once('bd.php');
$bdd = getBD();

// Vérifier que le paiement Stripe a bien été validé
if (!isset($_SESSION['paiement_ok']) || $_SESSION['paiement_ok'] !== true) {
    die("Vous devez payer avant de valider la commande.");
}

// Vérifie que le client est connecté
if (!isset($_SESSION['client'])) {
    header('Location: connexion.php');
    exit;
}

// Vérifie que le panier n'est pas vide
if (empty($_SESSION['panier'])) {
    header("Location: panier.php");
    exit;
}

$id_client = $_SESSION['client']['id'];
$panier = $_SESSION['panier'];

$checkStock = $bdd->prepare("
    SELECT quantite
    FROM articles
    WHERE id_art = :id_art
    FOR UPDATE
");

$insertCommande = $bdd->prepare("
    INSERT INTO commandes (id_art, id_client, quantite, envoi)
    VALUES (:id_art, :id_client, :quantite, FALSE)
");

$updateStock = $bdd->prepare("
    UPDATE articles
    SET quantite = quantite - :quantite
    WHERE id_art = :id_art AND quantite >= :quantite
");

// Transaction pour garantir l'atomicité
$bdd->beginTransaction();

try {
    foreach ($panier as $id_art => $details) {

        $quantite = (int)$details['quantite'];

        $checkStock->execute(['id_art' => $id_art]);
        $article = $checkStock->fetch();

        if (!$article || $article['quantite'] < $quantite) {
            $bdd->rollBack();
            die("Stock insuffisant pour l'article.");
        }

        $insertCommande->execute([
            'id_art'    => $id_art,
            'id_client' => $id_client,
            'quantite'  => $quantite
        ]);

        $updateStock->execute([
            'quantite' => $quantite,
            'id_art'   => $id_art
        ]);
    }

    $bdd->commit();

} catch (Exception $e) {
    $bdd->rollBack();
    error_log("Erreur commande : " . $e->getMessage());
    die("Une erreur est survenue lors de la commande. Veuillez réessayer.");
}

// Nettoyage
unset($_SESSION['panier']);
unset($_SESSION['paiement_ok']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande validée</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="fefe">
    <h2>Votre commande a bien été enregistrée</h2>
    <p>Merci pour votre achat.</p>
    <a href="index.php" class="btn-green">Retour à l'accueil</a>
</div>
</body>
</html>
