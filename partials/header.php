<?php
require_once __DIR__ . "/../functions/tools.php";
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold py-1 my-0" href="/webimmo/">
            <img src="/webimmo/assets/img/logo-webimmo-w-dark.png" alt="Logo Webimmo" class="brand-logo" style="width: 32px; height: 32px; object-fit: cover;">
            <span class="brand-title">Webimmo</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Afficher le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/webimmo/">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/webimmo/pages/properties.php">Voir nos biens</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/webimmo/pages/contact.php">Contact</a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <?php if (check_connected_user()): ?>
                    <a class="btn btn-outline-primary" href="/webimmo/pages/dashboard.php">Dashboard</a>
                    <a class="btn btn-primary" href="/webimmo/pages/deconnexion.php">Deconnexion</a>
                <?php else: ?>
                    <a class="btn btn-outline-secondary" href="/webimmo/pages/connexion.php">Connexion</a>
                    <a class="btn btn-primary" href="/webimmo/pages/register.php">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
