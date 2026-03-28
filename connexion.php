<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="validationConnexion.js" defer></script>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <title>Tatrott</title>
</head>
<body>
    <div class="fefe">

        <a href="nouveauClient.php" class="btn-green"
         style="display:block; text-align:center; margin-top:30px;">
            Créer un compte
        </a>

        <form action="connecter.php" method="post" class="form-connexion">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <h2>Connexion</h2>

            <label>Email :
                <input type="email" name="mail" class="input-text"
                       value="<?php if (isset($_GET['mail'])) echo htmlspecialchars($_GET['mail']); ?>">
                       <span class="error"></span>
            </label><br>

            <label>Mot de passe :
                <input type="password" name="mdp" class="input-text" required>
                <span class="error"></span>
            </label><br>

            <button type="submit" class="btn-submit">Valider</button>
        </form>

    </div>
</body>
</html>
