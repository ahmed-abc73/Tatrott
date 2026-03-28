<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: historique.php");
    exit;
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Erreur CSRF : requête invalide.");
}

if (!isset($_SESSION['client'])) {
    header("Location: connexion.php");
    exit;
}

require_once("bd.php");
$bdd = getBD();

if (!isset($_POST['id_commande'])) {
    header("Location: historique.php");
    exit;
}

$id = (int)$_POST['id_commande'];
$id_client = (int)$_SESSION['client']['id'];

// Vérification que la commande appartient bien au client connecté
$sql = "UPDATE commandes SET envoi = 1 WHERE id_commande = ? AND id_client = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$id, $id_client]);

header("Location: historique.php");
exit;
?>
