<?php
session_start();

require_once "../functions/properties.php";

$filters = [
    "search" => trim($_GET["search"] ?? ""),
    "typology" => trim($_GET["typology"] ?? ""),
    "min_price" => trim($_GET["min_price"] ?? ""),
    "max_price" => trim($_GET["max_price"] ?? ""),
    "min_surface" => trim($_GET["min_surface"] ?? ""),
    "min_rooms" => trim($_GET["min_rooms"] ?? ""),
    "sort" => trim($_GET["sort"] ?? "recent"),
];

$result = get_filtered_properties($filters);
$typologies = get_property_typologies();
$hasActiveFilters = false;

foreach ($filters as $key => $value) {
    if ($key === "sort") {
        continue;
    }

    if ($value !== "") {
        $hasActiveFilters = true;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
    <title>Biens immobiliers</title>
</head>
<body>
    <?php require_once "../partials/header.php"; ?>

    <div class="container page-shell">
        <div class="hero-panel mb-5">
            <div class="row align-items-end g-4">
                <div class="col-lg-8">
                    <p class="hero-eyebrow">Selection Webimmo</p>
                    <h1 class="hero-title">Des biens qui donnent envie de visiter.</h1>
                    <p class="hero-text">Parcours une selection de proprietes presentees avec une interface plus claire, plus douce et plus moderne, puis affine ta recherche en quelques secondes.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex justify-content-lg-end flex-wrap gap-3">
                        <div class="stats-chip">
                            <strong><?php echo count($result); ?></strong>
                            <span>resultat(s)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-5">
            <div class="card-body p-4">
                <form method="GET" class="row g-3">
                    <div class="col-lg-4">
                        <label for="search" class="form-label">Recherche</label>
                        <input type="text" id="search" name="search" class="form-control" placeholder="Nom du bien ou mot-cle" value="<?php echo htmlspecialchars($filters["search"]); ?>">
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <label for="typology" class="form-label">Type</label>
                        <select id="typology" name="typology" class="form-select">
                            <option value="">Tous</option>
                            <?php foreach ($typologies as $typology): ?>
                                <option value="<?php echo htmlspecialchars($typology); ?>" <?php echo $filters["typology"] === $typology ? "selected" : ""; ?>>
                                    <?php echo htmlspecialchars($typology); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <label for="min_price" class="form-label">Budget min</label>
                        <input type="number" min="0" id="min_price" name="min_price" class="form-control" value="<?php echo htmlspecialchars($filters["min_price"]); ?>">
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <label for="max_price" class="form-label">Budget max</label>
                        <input type="number" min="0" id="max_price" name="max_price" class="form-control" value="<?php echo htmlspecialchars($filters["max_price"]); ?>">
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <label for="min_surface" class="form-label">Surface min</label>
                        <input type="number" min="0" id="min_surface" name="min_surface" class="form-control" value="<?php echo htmlspecialchars($filters["min_surface"]); ?>">
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <label for="min_rooms" class="form-label">Pieces min</label>
                        <input type="number" min="0" id="min_rooms" name="min_rooms" class="form-control" value="<?php echo htmlspecialchars($filters["min_rooms"]); ?>">
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label for="sort" class="form-label">Trier par</label>
                        <select id="sort" name="sort" class="form-select">
                            <option value="recent" <?php echo $filters["sort"] === "recent" ? "selected" : ""; ?>>Plus recents</option>
                            <option value="price_asc" <?php echo $filters["sort"] === "price_asc" ? "selected" : ""; ?>>Prix croissant</option>
                            <option value="price_desc" <?php echo $filters["sort"] === "price_desc" ? "selected" : ""; ?>>Prix decroissant</option>
                            <option value="surface_desc" <?php echo $filters["sort"] === "surface_desc" ? "selected" : ""; ?>>Plus grande surface</option>
                        </select>
                    </div>
                    <div class="col-12 d-flex flex-column flex-sm-row gap-3">
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                        <a href="/webimmo/pages/properties.php" class="btn btn-outline-secondary">Reinitialiser</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row align-items-end mb-4">
            <div class="col-md-8">
                <h2 class="section-title mb-2">Nos biens</h2>
                <p class="section-subtitle">Une presentation plus lisible des surfaces, pieces et descriptions de chaque annonce.</p>
            </div>
        </div>

        <?php if (empty($result)): ?>
            <?php if ($hasActiveFilters): ?>
                <div class="empty-state">
                    <h2 class="mb-3">Aucun bien ne correspond a votre recherche</h2>
                    <p class="section-subtitle">Essaie de retirer un filtre ou d'ajuster ton budget pour afficher plus d'annonces.</p>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h2 class="mb-3">Aucun bien disponible pour le moment</h2>
                    <p class="section-subtitle">Ajoute tes premiers biens pour commencer a construire une vitrine immobiliere plus complete.</p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($result as $property): ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="card property-card h-100">
                            <img src="../assets/images_properties/<?php echo htmlspecialchars($property["image"]); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($property["name"]); ?>">

                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($property["name"]); ?></h5>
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
