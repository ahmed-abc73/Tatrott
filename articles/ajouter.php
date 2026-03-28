<?php
session_start();
require_once("../bd.php");

// Vérification CSRF
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Erreur CSRF : requête invalide.");
}

// Vérification connexion
if (!isset($_SESSION['client'])) {
    header("Location: ../connexion.php");
    exit;
}

$bdd = getBD();

$id_art  = (int)$_POST['id_art'];
$quantite = (int)$_POST['quantite'];

if ($id_art <= 0 || $quantite <= 0) {
    die("Données invalides.");
}

// Vérifier stock (colonne quantite)
$stmt = $bdd->prepare("SELECT quantite FROM articles WHERE id_art = ?");
$stmt->execute([$id_art]);
$stock = (int)$stmt->fetchColumn();

if ($quantite > $stock) {
    die("Stock insuffisant !");
}

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if (isset($_SESSION['panier'][$id_art])) {
    if ($_SESSION['panier'][$id_art]['quantite'] + $quantite > $stock) {
        die("Stock insuffisant !");
    }
    $_SESSION['panier'][$id_art]['quantite'] += $quantite;
} else {
    $_SESSION['panier'][$id_art] = [
        'id_art'   => $id_art,
        'quantite' => $quantite
    ];
}

header("Location: ../index.php");
exit;
