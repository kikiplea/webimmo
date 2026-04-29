<?php

session_start();

require_once "../functions/properties.php";
require_once "../functions/contacts.php";
require_once "../functions/tools.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /webimmo/pages/contact.php");
    exit;
}

$propertyId = isset($_POST["property_id"]) && $_POST["property_id"] !== ""
    ? (int) $_POST["property_id"]
    : null;

$formData = [
    "lastname" => trim($_POST["lastname"] ?? ""),
    "firstname" => trim($_POST["firstname"] ?? ""),
    "email" => trim($_POST["email"] ?? ""),
    "phone" => trim($_POST["phone"] ?? ""),
    "message" => trim($_POST["message"] ?? ""),
];

$_SESSION["contact_old"] = $formData;

if (
    $formData["lastname"] === "" ||
    $formData["firstname"] === "" ||
    $formData["email"] === "" ||
    $formData["message"] === ""
) {
    set_flash_message("danger", "Merci de remplir tous les champs obligatoires du formulaire.");
    $redirect = "/webimmo/pages/contact.php" . ($propertyId ? "?id=" . $propertyId : "");
    header("Location: " . $redirect);
    exit;
}

if (!filter_var($formData["email"], FILTER_VALIDATE_EMAIL)) {
    set_flash_message("danger", "L'adresse email saisie n'est pas valide.");
    $redirect = "/webimmo/pages/contact.php" . ($propertyId ? "?id=" . $propertyId : "");
    header("Location: " . $redirect);
    exit;
}

$property = null;
$agentId = null;

if ($propertyId) {
    $property = get_one_property_by_id($propertyId);

    if (!$property) {
        set_flash_message("danger", "Le bien selectionne est introuvable.");
        header("Location: /webimmo/pages/contact.php");
        exit;
    }

    $agentId = (int) $property["user_id"];
}

$saved = create_contact_request([
    "property_id" => $property ? (int) $property["id"] : null,
    "agent_id" => $agentId,
    "lastname" => $formData["lastname"],
    "firstname" => $formData["firstname"],
    "email" => $formData["email"],
    "phone" => $formData["phone"],
    "message" => $formData["message"],
]);

if (!$saved) {
    set_flash_message("danger", "La demande n'a pas pu etre envoyee. Merci de reessayer.");
    $redirect = "/webimmo/pages/contact.php" . ($propertyId ? "?id=" . $propertyId : "");
    header("Location: " . $redirect);
    exit;
}

unset($_SESSION["contact_old"]);
set_flash_message("success", "Votre demande a bien ete envoyee. Un agent Webimmo vous recontactera rapidement.");

$redirect = "/webimmo/pages/contact.php" . ($propertyId ? "?id=" . $propertyId : "");
header("Location: " . $redirect);
exit;
