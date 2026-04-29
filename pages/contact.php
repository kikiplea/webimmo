<?php
session_start();

require_once "../functions/properties.php";
require_once "../functions/tools.php";

$property = null;
$flash = get_flash_message();
$oldForm = $_SESSION["contact_old"] ?? [];

if (isset($_GET["id"]) && $_GET["id"] !== "") {
    $property = get_one_property_by_id((int) $_GET["id"]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Contact</title>
</head>
<body>
    <?php require_once "../partials/header.php"; ?>

    <main class="container page-shell py-5">
        <div class="row justify-content-center g-4">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <p class="hero-eyebrow mb-2">Contact</p>
                        <h1 class="section-title mb-3">Parlons de votre projet immobilier</h1>
                        <p class="section-subtitle mb-4">Laissez vos coordonnees et un agent Webimmo vous recontactera rapidement.</p>

                        <?php if ($property): ?>
                            <div class="p-3 rounded bg-light border mb-4">
                                <p class="mb-1"><strong>Bien concerne</strong></p>
                                <p class="mb-1"><?php echo htmlspecialchars($property["name"]); ?></p>
                                <p class="mb-0 text-muted"><?php echo htmlspecialchars($property["typology"]); ?> • <?php echo number_format((float) $property["price"], 2, ',', ' '); ?> EUR</p>
                            </div>
                        <?php endif; ?>

                        <div class="small text-muted">
                            <p class="mb-2">Email : contact@webimmo.fr</p>
                            <p class="mb-2">Telephone : 06 33 47 77 59</p>
                            <p class="mb-0">Disponibilite : du lundi au samedi, de 9h a 18h.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h4 mb-4">Contacter un agent</h2>
                        <?php if ($flash): ?>
                            <div class="alert alert-<?php echo htmlspecialchars($flash["type"]); ?>" role="alert">
                                <?php echo htmlspecialchars($flash["message"]); ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="../traitements/traitement_contact.php">
                            <?php if ($property): ?>
                                <input type="hidden" name="property_id" value="<?php echo (int) $property["id"]; ?>">
                            <?php endif; ?>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="lastname" class="form-label">Nom</label>
                                    <input type="text" id="lastname" name="lastname" class="form-control" placeholder="Votre nom" value="<?php echo htmlspecialchars($oldForm["lastname"] ?? ""); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="firstname" class="form-label">Prenom</label>
                                    <input type="text" id="firstname" name="firstname" class="form-control" placeholder="Votre prenom" value="<?php echo htmlspecialchars($oldForm["firstname"] ?? ""); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="Votre email" value="<?php echo htmlspecialchars($oldForm["email"] ?? ""); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Telephone</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Votre telephone" value="<?php echo htmlspecialchars($oldForm["phone"] ?? ""); ?>">
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea id="message" name="message" class="form-control" rows="6" required><?php echo htmlspecialchars($oldForm["message"] ?? ($property ? "Bonjour, je souhaite etre recontacte au sujet du bien " . $property["name"] . "." : "")); ?></textarea>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                                <button type="submit" class="btn btn-primary">Envoyer</button>
                                <a href="/webimmo/pages/properties.php" class="btn btn-outline-secondary">Retour aux biens</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php unset($_SESSION["contact_old"]); ?>
