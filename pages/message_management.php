<?php
session_start();

require_once "../functions/users.php";
require_once "../functions/contacts.php";
require_once "../functions/properties.php";
require_once "../functions/tools.php";

$user = get_user_by_session();
if (!$user) {
    header("Location: /webimmo/pages/connexion.php");
    exit;
}

$agentId = $user["id"];
$contact_requests = get_contact_requests_by_agent($agentId);
$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Gestion des messages - Webimmo</title>
</head>
<body>
    <?php require_once "../partials/header.php"; ?>

    <main class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2">Mes demandes de contact (<?php echo count($contact_requests); ?>)</h1>
            <a href="/webimmo/pages/dashboard.php" class="btn btn-outline-secondary">Retour au tableau de bord</a>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?> mb-4" role="alert">
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($contact_requests)): ?>
            <div class="text-center py-5">
                <h3>Aucune demande de contact</h3>
                <p class="text-muted">Les prospects vous contacteront bientôt via le formulaire.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Prospect</th>
                            <th>Email / Téléphone</th>
                            <th>Biens concernés</th>
                            <th>Message</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contact_requests as $request): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($request['created_at'])); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($request['firstname'] . ' ' . $request['lastname']); ?></strong>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($request['email']); ?><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($request['phone'] ?? 'Non fourni'); ?></small>
                                </td>
                                <td>
                                    <?php if ($request['property_id'] && $request['property_name']): ?>
                                        <a href="/webimmo/pages/single_property.php?id=<?php echo (int)$request['property_id']; ?>" class="badge bg-primary">
                                            <?php echo htmlspecialchars($request['property_name']); ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nouveau projet</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo nl2br(htmlspecialchars(substr($request['message'], 0, 100))); ?>...</td>
                                <td>
                                    <a href="mailto:<?php echo htmlspecialchars($request['email']); ?>" class="btn btn-sm btn-success">Répondre</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
