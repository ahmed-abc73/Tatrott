<?php
session_start();
require_once 'bd.php';
require 'vendor/autoload.php';

// Vérification du panier
if (empty($_SESSION['panier'])) {
    header("Location: panier.php");
    exit;
}

// Récupération du session_id Stripe
$session_id = $_GET['session_id'] ?? '';
if ($session_id === '') {
    die("Paramètre de session manquant.");
}

// Vérification du paiement auprès de Stripe
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

try {
    $stripeSession = \Stripe\Checkout\Session::retrieve($session_id);
} catch (\Stripe\Exception\ApiErrorException $e) {
    error_log("Stripe retrieve error: " . $e->getMessage());
    die("Impossible de vérifier le paiement. Contactez le support.");
}

if ($stripeSession->payment_status !== 'paid') {
    die("Paiement non confirmé. Veuillez réessayer.");
}

// Paiement confirmé
$_SESSION['paiement_ok'] = true;

header("Location: acheter.php");
exit;
