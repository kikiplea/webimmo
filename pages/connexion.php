<?php
session_start();
require_once "../functions/tools.php";

$flash = get_flash_message();
$oldMail = $_SESSION["login_old_mail"] ?? "";
unset($_SESSION["login_old_mail"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Connexion</title>
</head>
<body>
    <?php require_once "../partials/header.php"; ?>

    <div class="container page-shell">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="auth-card">
                    <p class="hero-eyebrow text-center"></p>
                    <h1 class="auth-title text-center mb-2">Connexion</h1>
                    <p class="auth-subtitle text-center">Retrouve ton espace personnel et gere tes biens en quelques clics.</p>

                    <?php if ($flash): ?>
                        <div class="alert alert-<?php echo htmlspecialchars($flash["type"]); ?>" role="alert">
                            <?php echo htmlspecialchars($flash["message"]); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="../traitements/traitement_connexion.php">
                        <div class="mb-3">
                            <label class="form-label" for="mail">Adresse mail :</label>
                            <input class="form-control" type="text" name="mail" id="mail" value="<?php echo htmlspecialchars($oldMail); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="mdp">Mot de passe :</label>
                            <input class="form-control" type="password" name="mdp" id="mdp" required>
                        </div>

                        <button class="btn btn-primary w-100 mt-2">Se connecter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
