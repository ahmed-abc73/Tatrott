<?php


require_once("bd.php");

$bdd = getBD();

// récupérer les données
$nom    = $_POST['n'];
$prenom = $_POST['p'];
$adresse= $_POST['adr'];
$numero = $_POST['num'];
$mail   = $_POST['mail'];
$mdp1   = $_POST['mdp1'];
$mdp2   = $_POST['mdp2'];

// Vérifications simples
if(empty($nom) || empty($prenom) || empty($mail)){
    echo "Champs obligatoires manquants";
    exit;
}

if($mdp1 !== $mdp2){
    echo "Les mots de passe ne correspondent pas";
    exit;
}

// Vérifier email déjà existant
$sql = "SELECT mail FROM client WHERE mail = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$mail]);

if($stmt->rowCount() > 0){
    echo "Cet email existe déjà";
    exit;
}

// Hash du mot de passe
$mdpHash = password_hash($mdp1, PASSWORD_DEFAULT);

// Insertion
$sql = "INSERT INTO client (nom, prenom, adresse, numero, mail, mdp)
        VALUES (?,?,?,?,?,?)";

$stmt = $bdd->prepare($sql);

if($stmt->execute([$nom, $prenom, $adresse, $numero, $mail, $mdpHash])){
    echo "OK";
} else {
    echo "Erreur lors de l'inscription";
}
?>
