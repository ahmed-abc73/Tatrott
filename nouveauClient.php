<?php 
session_start();
if (!isset($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="validation_nv.js" defer></script>
	<title>Nouveau client</title>
	<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
	<div class="logo-container">
        <img src="logo.png" alt="Logo Tatrott" class="logoo">
    </div>
	<form  action="enregistrement.php" method="post" id="form-inscription" class="form-inscription">
		<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
		<div class="form-header">
			<h2>crée un compte</h2>
		</div>   
			<label>Nom : <input type="text" name="n" class="input-text" value="<?php if (isset($_GET['n'])) echo htmlspecialchars($_GET['n']); ?>"></label><br>
			<label>Prénom : <input type="text" name="p" class="input-text" value="<?php if (isset($_GET['p'])) echo htmlspecialchars($_GET['p']); ?>"></label><br>
			<label>Adresse : <input type="text" name="adr" class="input-text" value="<?php if (isset($_GET['adr'])) echo htmlspecialchars($_GET['adr']); ?>"></label><br>
			<label>Téléphone : <input type="text" name="num" class="input-text" value="<?php if (isset($_GET['num'])) echo htmlspecialchars($_GET['num']); ?>"></label><br>
			<label>Email : <input type="email" name="mail" class="input-text" value="<?php if (isset($_GET['mail'])) echo htmlspecialchars($_GET['mail']); ?>"></label><br>
			<label>Mot de passe : <input type="password" name="mdp1" class="input-text" required></label><br>
			<label>Confirmer mot de passe : <input type="password" name="mdp2" class="input-text" required></label><br>

			<div id="result" style="font-weight:bold; margin-top:10px;"></div>

			<button type="submit" id="submit" class="btn-submit" disabled>Valider</button>
	</form>
	
	


</body>
</html>
