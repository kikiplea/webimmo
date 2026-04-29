<?php
session_start();
require_once __DIR__ . "/functions/properties.php";

$properties = get_all_properties();
$featuredProperties = array_slice($properties, 0, 3);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/style.css">
    <title>Accueil</title>
</head>
<body>
    <?php require_once __DIR__ . "/partials/header.php"; ?>

    <main class="container page-shell">
        <section class="hero-panel home-hero mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <p class="hero-eyebrow">Webimmo</p>
                    <h1 class="hero-title">Trouvez le bien qui vous ressemble.</h1>
                    <p class="hero-text">Explorez une selection de biens presentes avec clarte, elegance et une experience plus fluide pour vos futurs projets immobiliers.</p>

                    <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                        <a href="/webimmo/pages/properties.php" class="btn btn-primary">Voir nos biens</a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="home-highlight-card">
                        <p class="home-highlight-label">Apercu rapide</p>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="stats-chip w-100">
                                    <strong><?php echo count($properties); ?></strong>
                                    <span>biens disponibles</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stats-chip w-100">
                                    <strong>100%</strong>
                                    <span>experience simplifiee</span>
                                </div>
                            </div>
                        </div>
                        <p class="home-highlight-text">Une vitrine immobiliere plus propre pour mieux presenter chaque annonce et donner envie de visiter.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <h2 class="feature-title">Selection soignee</h2>
                        <p class="feature-text">Des annonces mises en avant dans une interface claire, douce et facile a parcourir.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <h2 class="feature-title">Navigation fluide</h2>
                        <p class="feature-text">Accedez rapidement aux biens, a votre compte et a votre tableau de bord depuis n'importe quelle page.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <h2 class="feature-title">Presentation moderne</h2>
                        <p class="feature-text">Une identite plus premium qui inspire confiance et valorise chaque bien immobilier.</p>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="row align-items-end mb-4">
                <div class="col-md-8">
                    <p class="hero-eyebrow mb-2">A la une</p>
                    <h2 class="section-title mb-2">Quelques biens a decouvrir</h2>
                    <p class="section-subtitle">Un apercu des annonces disponibles actuellement sur Webimmo.</p>
                </div>
            </div>

            <?php if (empty($featuredProperties)): ?>
                <div class="empty-state">
                    <h2 class="mb-3">Aucun bien n'est encore en ligne</h2>
                    <p class="section-subtitle">La page d'accueil est prete. Il ne manque plus que tes premieres annonces.</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($featuredProperties as $property): ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="card property-card h-100">
                                <img src="./assets/images_properties/<?php echo htmlspecialchars($property["image"]); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($property["name"]); ?>">
                                <div class="card-body">
                                    <h3 class="card-title"><?php echo htmlspecialchars($property["name"]); ?></h3>
                                    <p class="mb-2"><strong>Type</strong> : <?php echo htmlspecialchars($property["typology"]); ?></p>
                                    <p class="card-text"><?php echo htmlspecialchars($property["description"]); ?></p>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong>Surface</strong> : <?php echo htmlspecialchars($property["surface"]); ?> m2</li>
                                    <li class="list-group-item"><strong>Pieces</strong> : <?php echo htmlspecialchars($property["nbr_rooms"]); ?></li>
                                    <li class="list-group-item"><strong>Prix</strong> : <?php echo number_format((float) $property["price"], 2, ',', ' '); ?> EUR</li>
                                </ul>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="/webimmo/pages/single_property.php?id=<?php echo $property['id']; ?>" class="btn btn-primary">Voir le bien</a>
                                        <a href="/webimmo/pages/contact.php?id=<?php echo $property['id']; ?>" class="btn btn-outline-secondary">Contacter un agent</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
