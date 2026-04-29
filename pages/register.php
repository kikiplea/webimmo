<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Inscription</title>
</head>
<body>
    <?php require_once "../partials/header.php"; ?>

    <div class="container page-shell">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="auth-card">
                    <p class="hero-eyebrow text-center">Nouveau compte</p>
                    <h1 class="auth-title text-center mb-2">Inscription</h1>
                    <p class="auth-subtitle text-center">Cree ton espace Webimmo pour publier et suivre tes annonces plus facilement.</p>

                    <form method="POST" action="../traitements/traitement_register.php">
                        <div class="mb-3">
                            <label class="form-label" for="mail">Adresse mail :</label>
                            <input class="form-control" type="text" name="mail" id="mail" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="user">Nom d'utilisateur :</label>
                            <input class="form-control" type="text" name="user" id="user" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="mdp">Mot de passe :</label>
                            <input class="form-control" type="password" name="mdp" id="mdp" required>
                        </div>

                        <button class="btn btn-primary w-100 mt-2">S'inscrire</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
