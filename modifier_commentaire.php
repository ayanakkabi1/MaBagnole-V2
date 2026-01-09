<?php
session_start();

require_once 'classes/Database.php';
require_once 'classes/blog/Commentaire.php';

use Blog\Commentaire;

if (!isset($_SESSION['client_id'])) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$pdo = $db->getPdo();

$client_id = (int) $_SESSION['client_id'];
$id_com = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_com <= 0) {
    die('ID invalide');
}




if ($com->getIdClient() !== $client_id) {
    die('Accès interdit');
}

$erreurs = [];
$success = false;

if (isset($_POST['submit_comment'])) {

    $titre_com = trim($_POST['titre_com']);
    $contenu_com = trim($_POST['contenu_com']);

    if (empty($titre_com) || empty($contenu_com)) {
        $erreurs[] = 'Tous les champs sont obligatoires';
    }

    if (empty($erreurs)) {
        Commentaire::modifierCommentaire($pdo, $id_com, $titre_com, $contenu_com);
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier commentaire – Ma Bagnole</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-black font-sans uppercase">

<header class="border-b-8 border-black p-6 flex justify-between items-center sticky top-0 bg-white z-50">
    <a href="mes_commentaires.php" class="text-xl font-black italic hover:underline decoration-4">
        ← MES_COMMENTAIRES
    </a>
</header>

<section class="max-w-4xl mx-auto p-8 mb-20">

    <div class="mb-12 border-l-8 border-black pl-6">
        <h2 class="text-5xl font-black italic leading-none">Modifier le commentaire</h2>
        <p class="font-bold opacity-50 italic mt-2">Mettez à jour votre feedback.</p>
    </div>

    <?php if (!empty($erreurs)): ?>
        <div class="border-4 border-red-600 bg-red-100 p-4 mb-6">
            <ul class="text-red-700 font-bold text-sm">
                <?php foreach ($erreurs as $erreur): ?>
                    <li>• <?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="border-4 border-green-600 bg-green-100 p-4 mb-6">
            Commentaire modifié avec succès
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-10">

        <div class="bg-white border-8 border-black p-8 shadow-[15px_15px_0px_0px_rgba(0,0,0,1)]">
            <div class="grid grid-cols-1 gap-8">

                <div class="flex flex-col">
                    <label class="text-xs font-black italic mb-2">Sujet du message</label>
                    <input type="text"
                           name="titre_com"
                           value="<?= htmlspecialchars($com->getTitreCom()) ?>"
                           required
                           class="border-4 border-black p-4 text-xl font-black outline-none">
                </div>

                <div class="flex flex-col">
                    <label class="text-xs font-black italic mb-2">Commentaire</label>
                    <textarea name="contenu_com"
                              rows="6"
                              required
                              class="border-4 border-black p-6 font-bold italic outline-none resize-none"><?= htmlspecialchars($com->getContenuCom()) ?></textarea>
                </div>

            </div>
        </div>

        <button type="submit"
                name="submit_comment"
                class="bg-black text-white border-8 border-black px-12 py-5 text-2xl font-black italic uppercase hover:bg-white hover:text-black transition-all">
            Modifier_Commentaire →
        </button>

    </form>

</section>

<footer class="bg-black text-white p-12 text-center">
    <p class="text-[10px] font-black tracking-widest uppercase opacity-50">
        Gazette_Officielle_Ma_Bagnole_2026
    </p>
</footer>

</body>
</html>
