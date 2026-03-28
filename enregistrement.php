<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur CSRF : requête invalide.");
    }
}
?>
<html>
<head>
	<meta charset="utf-8">
	<title>Nouveau client</title>
</head>

<body>

	<?php
		require_once("bd.php");

		if (empty($_POST['mdp1']) || empty($_POST['mdp2']) || empty($_POST['n']) ||
			empty($_POST['p']) || empty($_POST['adr']) || empty($_POST['mail']) ||
			empty($_POST['num']) || ($_POST['mdp1'] !== $_POST['mdp2'])) {

					$url = "nouveauClient.php?n="   . urlencode($_POST['n'])   .
						   "&p="   . urlencode($_POST['p'])   .
						   "&adr=" . urlencode($_POST['adr']) .
						   "&num=" . urlencode($_POST['num']) .
						   "&mail=". urlencode($_POST['mail']);

					echo '<meta http-equiv="refresh" content="3;url=' . htmlspecialchars($url) . '">';

				} else {
					echo '<meta http-equiv="refresh" content="3;url=connexion.php">';
				}
	?>

	<?php
		function enregistrer($nom, $prenom, $adresse, $numero, $mail, $mdpHash) {
			$bdd = getBD();

			// Vérification email unique
			$check = $bdd->prepare("SELECT COUNT(*) FROM client WHERE mail = :mail");
			$check->execute(['mail' => $mail]);
			if ($check->fetchColumn() > 0) {
				die("Cet email est déjà utilisé.");
			}

			$sql = "INSERT INTO client (nom, prenom, adresse, numero, mail, mdp)
					VALUES (:nom, :prenom, :adresse, :numero, :mail, :mdp)";
			$stmt = $bdd->prepare($sql);
			$stmt->execute([
				'nom'     => $nom,
				'prenom'  => $prenom,
				'adresse' => $adresse,
				'numero'  => $numero,
				'mail'    => $mail,
				'mdp'     => $mdpHash
			]);
		}

		$nom     = $_POST['n'];
		$prenom  = $_POST['p'];
		$adresse = $_POST['adr'];
		$numero  = $_POST['num'];
		$mail    = $_POST['mail'];
		$mdp1    = $_POST['mdp1'];
		$mdp2    = $_POST['mdp2'];

		$mdpHash = password_hash($mdp1, PASSWORD_DEFAULT);

		if ($mdp1 == $mdp2 && !empty($nom) && !empty($prenom) && !empty($mail) && !empty($adresse)) {
			enregistrer($nom, $prenom, $adresse, $numero, $mail, $mdpHash);
			echo "Client enregistré avec succès !";
		} else {
			echo "Erreur : mot de passe différent ou champ vide.";
		}
	?>

</body>
</html>
