<?php
session_start();
require_once 'bd.php';
require 'vendor/autoload.php';

$bdd = getBD();

// Vérifier panier existant
if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
    die("Panier vide");
}

// Vérification du stock
foreach ($_SESSION['panier'] as $id_art => $item) {
    $stmt = $bdd->prepare("SELECT quantite FROM articles WHERE id_art = ?");
    $stmt->execute([$id_art]);
    $stock = $stmt->fetchColumn();

    if ($item['quantite'] > $stock) {
        die("Stock insuffisant pour l'article $id_art.");
    }
}

// Clé Stripe depuis .env
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

// Construire items Stripe
$line_items = [];

foreach ($_SESSION['panier'] as $id_art => $item) {
    $stmt = $bdd->prepare("SELECT nom, prix FROM articles WHERE id_art = ?");
    $stmt->execute([$id_art]);
    $art = $stmt->fetch();

    $line_items[] = [
        'price_data' => [
            'currency' => 'eur',
            'product_data' => ['name' => $art['nom']],
            'unit_amount' => intval($art['prix'] * 100),
        ],
        'quantity' => $item['quantite'],
    ];
}

$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => $line_items,
    'mode' => 'payment',
    'success_url' => 'http://localhost:8888/bekakria/success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url' => 'http://localhost:8888/bekakria/panier.php',
]);

header("Location: " . $session->url);
exit;
