<?php
session_start();

require_once 'classes/Database.php';
require_once 'classes/blog/Commentaire.php';

use Blog\Commentaire;

if (!isset($_SESSION['client_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_POST['id_commentaire'])) {
    die('ID manquant');
}

$db = new Database();
$pdo = $db->getPdo();

$client_id = (int) $_SESSION['client_id'];
$id_com = (int) $_POST['id_commentaire'];

if ($id_com <= 0) {
    die('ID invalide');
}

$com = Commentaire::getById($pdo, $id_com);

if (!$com) {
    die('Commentaire introuvable');
}

if ($com->getIdClient() !== $client_id) {
    die('Accès interdit');
}

Commentaire::softDelete($pdo, $id_com, $client_id);

header('Location: mes_commentaires.php');
exit;
