<?php
session_start();

// Vérification CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
   !isset($_POST['csrf_token']) ||
   $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Erreur CSRF : requête invalide.");
}

require_once("bd.php");
$bd = getBD();

$mail = $_POST['mail'] ?? '';
$mdp  = $_POST['mdp'] ?? '';

// Vérification champs vides
if ($mail === '' || $mdp === '') {
    header("Location: connexion.php?error=empty");
    exit;
}

// 1️⃣ On récupère l’utilisateur par email uniquement
$sql = "SELECT * FROM client WHERE mail = :mail";
$stmt = $bd->prepare($sql);
$stmt->execute(['mail' => $mail]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    header("Location: connexion.php?error=mail");
    exit;
}

// 2️⃣ Le mot de passe est comparé avec password_verify
if (!password_verify($mdp, $client['mdp'])) {
    header("Location: connexion.php?error=mdp");
    exit;
}

// 3️⃣ Connexion réussie
$_SESSION['client'] = [
    'id'      => $client['id_client'],
    'nom'     => $client['nom'],
    'prenom'  => $client['prenom'],
    'mail'    => $client['mail'],
    'adresse' => $client['adresse']
];

header("Location: index.php");
exit;
?>
