<?php
session_start();
require_once("bd.php");
require 'vendor/autoload.php';

// Vérification du panier
if (empty($_SESSION['panier'])) {
    die("Votre panier est vide.");
}

// Clé Stripe depuis .env
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

$bdd = getBD();

// Récupérer les articles + stock réel
$ids = array_keys($_SESSION['panier']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$sql = "SELECT id_art, nom, prix, quantite
        FROM articles
        WHERE id_art IN ($placeholders)";
$stmt = $bdd->prepare($sql);
$stmt->execute($ids);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$line_items = [];

// Vérification du stock AVANT Stripe
foreach ($articles as $art) {

    $id = $art['id_art'];
    $stock = (int)$art['quantite'];
    $qtePanier = (int)$_SESSION['panier'][$id]['quantite'];

    if ($qtePanier > $stock) {
        die("Stock insuffisant pour le produit : " . htmlspecialchars($art['nom']));
    }

    $line_items[] = [
        'price_data' => [
            'currency' => 'eur',
            'product_data' => [
                'name' => $art['nom'],
            ],
            'unit_amount' => intval($art['prix'] * 100),
        ],
        'quantity' => $qtePanier,
    ];
}

// Création de la session Stripe Checkout
$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => $line_items,
    'mode' => 'payment',
    'success_url' => 'http://localhost:8888/bekakria/success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url' => 'http://localhost:8888/bekakria/panier.php',
]);

// Redirection vers Stripe
header("Location: " . $session->url);
exit;
