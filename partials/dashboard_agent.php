<?php if($_SESSION["role"] === "agent"): 
require_once "../functions/properties.php";
require_once "../functions/contacts.php";

$result = get_properties_about_user($_SESSION["user_id"]);
$contactRequests = get_contact_requests_by_agent($_SESSION["user_id"]);
$propertyStats = get_property_stats_by_user($_SESSION["user_id"]);
?>

<div class="container mb-4">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="hero-eyebrow mb-2">Biens geres</p>
                    <h3 class="display-6 mb-1"><?php echo (int) $propertyStats["total_properties"]; ?></h3>
                    <p class="text-muted mb-0">annonce(s) actuellement dans votre portefeuille</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="hero-eyebrow mb-2">Valeur cumulee</p>
                    <h3 class="h2 mb-1"><?php echo number_format((float) $propertyStats["total_value"], 2, ',', ' '); ?> EUR</h3>
                    <p class="text-muted mb-0">sur l'ensemble de vos biens publies</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="hero-eyebrow mb-2">Demandes entrantes</p>
                    <h3 class="display-6 mb-1"><?php echo count($contactRequests); ?></h3>
                    <p class="text-muted mb-0">contact(s) a suivre depuis votre tableau de bord</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <?php require_once "../partials/form_add_property.php"; ?>
        </div>
    </div>
</div>

<?php if(empty($result)): ?>
    <p>Vous ne gérez absolument aucune propriété !</p>
<?php else: ?>

<div class="container">
    <div class="row">
       
        <?php foreach($result as $property): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <img src="../assets/images_properties/<?php echo htmlspecialchars($property["image"]); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($property["name"]); ?>">

                    <div class="card-body">
                        <h5 class="card-title"><?php echo  htmlspecialchars($property["name"]); ?></h5>
                        <p class="mb-2">Type : <?php echo htmlspecialchars($property["typology"]); ?></p>
                        <p class="card-text"><?php echo  htmlspecialchars($property["description"]); ?></p>
                    </div>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Surface : <?php echo  htmlspecialchars($property["surface"]); ?></li>
                        <li class="list-group-item">nombre de pièce : <?php echo  htmlspecialchars($property["nbr_rooms"]); ?></li>
                        <li class="list-group-item">Prix : <?php echo number_format((float) $property["price"], 2, ',', ' '); ?> EUR</li>
                    </ul>

                    <div class="card-body property-actions">
                        <a href="/webimmo/pages/single_property.php?id=<?php echo (int) $property['id']; ?>" class="btn btn-primary">Voir</a>
                        <a href="/webimmo/pages/edit_property.php?id=<?php echo (int) $property['id']; ?>" class="btn btn-property-edit">Modifier</a>
                        <form class="property-actions-form" method="POST" action="../traitements/traitement_delete_property.php">
                            <input type="hidden" name="id" value="<?php echo (int) $property['id']; ?>">
                            <button class="btn btn-property-delete">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php endif; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
                        <div>
                            <p class="hero-eyebrow mb-1">Demandes recues</p>
                            <h3 class="h4 mb-0">Contacts en attente de suivi</h3>
                        </div>
                        <span class="badge text-bg-primary fs-6"><?php echo count($contactRequests); ?> demande(s)</span>
                    </div>

                    <?php if (empty($contactRequests)): ?>
                        <div class="alert alert-light border mb-0">
                            Aucune demande de contact pour le moment.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Client</th>
                                        <th>Bien</th>
                                        <th>Coordonnees</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($contactRequests as $request): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($request["firstname"] . " " . $request["lastname"]); ?></strong>
                                            </td>
                                            <td>
                                                <?php if (!empty($request["property_id"])): ?>
                                                    <a href="/webimmo/pages/single_property.php?id=<?php echo (int) $request["property_id"]; ?>">
                                                        <?php echo htmlspecialchars($request["property_name"]); ?>
                                                    </a>
                                                    <div class="small text-muted"><?php echo htmlspecialchars($request["property_typology"]); ?></div>
                                                <?php else: ?>
                                                    <span class="text-muted">Demande generale</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div><?php echo htmlspecialchars($request["email"]); ?></div>
                                                <?php if (!empty($request["phone"])): ?>
                                                    <div class="small text-muted"><?php echo htmlspecialchars($request["phone"]); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo nl2br(htmlspecialchars($request["message"])); ?></td>
                                            <td><?php echo htmlspecialchars(date("d/m/Y H:i", strtotime($request["created_at"]))); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
