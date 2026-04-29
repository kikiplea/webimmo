<?php
session_start();
require_once "../functions/tools.php";
$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title></title>
</head>
<body>
    <?php require_once "../partials/header.php"; ?>
    <?php
    if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] !== "") {
    ?>
        <div class="container page-shell">
            <div class="dashboard-shell">
                <h1 class="dashboard-title">Votre activite immobiliere, en toute simplicite</h1>
                <p class="dashboard-text">Gere ton activite, ajoute des biens et retrouve rapidement tes annonces.</p>
                <?php if ($flash): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($flash["type"]); ?> mt-4" role="alert">
                        <?php echo htmlspecialchars($flash["message"]); ?>
                    </div>
                <?php endif; ?>
                <div class="dashboard-welcome">
                    <p class="dashboard-welcome-label">Bonjour</p>
                    <h2 class="dashboard-welcome-name"><?php echo htmlspecialchars($_SESSION["username"]); ?></h2>
                    <p class="dashboard-welcome-text">Heureux de vous retrouver dans votre espace personnel.</p>
                </div>
            </div>
        </div>
        <?php
        require_once "../partials/dashboard_admin.php";
        require_once "../partials/dashboard_agent.php";
    } else {
        header("Location: /webimmo/pages/connexion.php");
    }
    ?>
    
</body>
</html>
