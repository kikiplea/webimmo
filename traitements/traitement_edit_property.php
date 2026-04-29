<?php
session_start();

require_once("../functions/properties.php");

const MAX_UPLOAD_BYTES = 6000000; // 6 MB
const ALLOWED_MIME = [
  'image/jpeg' => 'jpg',
  'image/png'  => 'png',
  'image/webp' => 'webp',
];

$uploadDir = '../assets/images_properties';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: /webimmo/pages/dashboard.php");
  exit;
}

if (empty($_SESSION["user_id"])) {
  header("Location: /webimmo/pages/connexion.php");
  exit;
}

if (
  !isset($_POST["id"], $_POST["property_name"], $_POST["nbr_rooms"], $_POST["surface"], $_POST["description"], $_POST["price"], $_POST["typology"]) ||
  trim($_POST["id"]) === '' ||
  trim($_POST["property_name"]) === '' ||
  trim($_POST["nbr_rooms"]) === '' ||
  trim($_POST["surface"]) === '' ||
  trim($_POST["description"]) === '' ||
  trim($_POST["price"]) === '' ||
  trim($_POST["typology"]) === ''
) {
  die('Champs obligatoires manquants');
}

$id = (int) trim($_POST['id']);
$name = trim($_POST['property_name']);
$nbr_room = trim($_POST['nbr_rooms']);
$surface = trim($_POST['surface']);
$desc = trim($_POST['description']);
$price = trim($_POST['price']);
$typology = trim($_POST['typology']);
$currentImage = $_POST["current_image"] ?? null;
$filename = $currentImage;

if ($id <= 0) {
  die('Identifiant du bien invalide');
}

if (!filter_var($nbr_room, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]])) {
  die('Nombre de pieces invalide');
}

if (!filter_var($surface, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
  die('Surface invalide');
}

if (!is_numeric($price) || (float) $price < 0) {
  die('Prix invalide');
}

if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
  $file = $_FILES['picture'];

  if ($file['size'] <= 0 || $file['size'] > MAX_UPLOAD_BYTES) {
    die('Taille image invalide');
  }

  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($file['tmp_name']);

  if (!isset(ALLOWED_MIME[$mime])) {
    die('Format image non autorise');
  }

  $ext = ALLOWED_MIME[$mime];
  $filename = uniqid() . '.' . $ext;
  $destination = $uploadDir . DIRECTORY_SEPARATOR . $filename;

  if (!move_uploaded_file($file['tmp_name'], $destination)) {
    die('Erreur deplacement image');
  }

  if (!empty($currentImage) && file_exists($uploadDir . DIRECTORY_SEPARATOR . $currentImage)) {
    @unlink($uploadDir . DIRECTORY_SEPARATOR . $currentImage);
  }
}

$ok = update_properties_with_users(
  $id,
  $name,
  $nbr_room,
  $surface,
  $desc,
  $filename,
  $price,
  $typology,
  (int) $_SESSION["user_id"]
);

if (!$ok) {
  if ($filename !== $currentImage && file_exists($uploadDir . DIRECTORY_SEPARATOR . $filename)) {
    @unlink($uploadDir . DIRECTORY_SEPARATOR . $filename);
  }

  die('Erreur BDD');
}

header("Location: /webimmo/pages/dashboard.php");
exit;
