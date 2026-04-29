<?php
session_start();

require_once "../functions/properties.php";

$property = null;

if (isset($_GET["id"]) && $_GET["id"] !== "") {
    $property = get_one_property_by_id((int) $_GET["id"]);
}

if (!$property) {
    header("Location: /webimmo/pages/properties.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title><?php echo htmlspecialchars($property["name"]); ?> | Webimmo</title>
</head>
<body class="bg-light">
    <?php require_once "../partials/header.php"; ?>

    <main class="container page-shell py-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 overflow-hidden">
                    <img src="../assets/images_properties/<?php echo htmlspecialchars($property["image"]); ?>" class="img-fluid w-100" alt="<?php echo htmlspecialchars($property["name"]); ?>">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
                            <div>
                                <p class="hero-eyebrow mb-2">Fiche bien</p>
                                <h1 class="section-title mb-2"><?php echo htmlspecialchars($property["name"]); ?></h1>
                                <p class="section-subtitle mb-0">Une annonce detaillee pour aider vos visiteurs a se projeter rapidement.</p>
                            </div>
                            <div class="text-lg-end">
                                <span class="badge text-bg-primary fs-6 mb-2"><?php echo htmlspecialchars($property["typology"]); ?></span>
                                <div class="h3 mb-0"><?php echo number_format((float) $property["price"], 2, ',', ' '); ?> EUR</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-4">
                                <div class="p-3 rounded bg-light border h-100 text-center">
                                    <div class="fw-semibold">Surface</div>
                                    <div class="fs-5"><?php echo htmlspecialchars($property["surface"]); ?> m2</div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="p-3 rounded bg-light border h-100 text-center">
                                    <div class="fw-semibold">Pieces</div>
                                    <div class="fs-5"><?php echo htmlspecialchars($property["nbr_rooms"]); ?></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="p-3 rounded bg-light border h-100 text-center">
                                    <div class="fw-semibold">Ajoute le</div>
                                    <div class="fs-6"><?php echo htmlspecialchars(date("d/m/Y", strtotime($property["created_at"]))); ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3">Description</h2>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($property["description"])); ?></p>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <a href="/webimmo/pages/contact.php?id=<?php echo (int) $property["id"]; ?>" class="btn btn-primary">Contacter un agent</a>
                            <a href="/webimmo/pages/properties.php" class="btn btn-outline-secondary">Retour aux biens</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <p class="hero-eyebrow mb-2">Points forts</p>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0">Presentation claire des informations essentielles</li>
                            <li class="list-group-item px-0">Mise en relation rapide avec un agent</li>
                            <li class="list-group-item px-0">Annonce visible sans obligation de connexion</li>
                        </ul>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <p class="hero-eyebrow mb-2">Votre contact</p>
                        <h2 class="h4 mb-3"><?php echo htmlspecialchars($property["agent_name"] ?? "Equipe Webimmo"); ?></h2>
                        <p class="text-muted mb-4">Un agent peut vous accompagner pour une visite, une estimation ou un premier echange sur votre projet.</p>
                        <?php if (!empty($property["agent_mail"])): ?>
                            <p class="mb-3"><strong>Email</strong><br><?php echo htmlspecialchars($property["agent_mail"]); ?></p>
                        <?php endif; ?>
                        <a href="/webimmo/pages/contact.php?id=<?php echo (int) $property["id"]; ?>" class="btn btn-outline-primary w-100">Demander un rappel</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
