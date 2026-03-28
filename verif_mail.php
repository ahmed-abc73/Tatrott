<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur CSRF : requête invalide.");
    }
}
require_once("bd.php");
$bdd = getBD();

$mail = $_POST['mail'];

$sql = "SELECT mail FROM client WHERE mail = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$mail]);

echo $stmt->fetch() ? "1" : "0";
?>
