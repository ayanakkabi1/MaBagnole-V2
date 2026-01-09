<?php
session_start();

require_once 'classes/Database.php';
require_once 'classes/blog/Theme.php';
require_once 'classes/blog/Article.php';
require_once 'classes/blog/Commentaire.php';

use Blog\Theme;
use Blog\Article;
use Blog\Commentaire;

if (!isset($_SESSION['client_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$db = new Database();
$pdo = $db->getPdo();

$themes = Theme::listerTousActifs($pdo);

$totalArticles = Article::countAll($pdo);
$articlesParTheme = Article::countByTheme($pdo);
$totalCommentaires = Commentaire::countAll($pdo);
$commentairesSupprimes = Commentaire::countSoftDeleted($pdo);

$editTheme = null;
if (isset($_GET['edit'])) {
    $editTheme = Theme::getById($pdo, (int)$_GET['edit']);
}

if (isset($_POST['save_theme'])) {
    $titre = trim($_POST['titre_theme']);
    $description = trim($_POST['description_theme']);
    $actif = isset($_POST['actif']) ? 1 : 0;

    if (!empty($_POST['id_theme'])) {
        Theme::update($pdo, (int)$_POST['id_theme'], $titre, $description, $actif);
    } else {
        Theme::create($pdo, $titre, $description, $actif);
    }

    header('Location: admin_blog.php');
    exit;
}

if (isset($_GET['toggle'])) {
    Theme::toggle($pdo, (int)$_GET['toggle']);
    header('Location: admin_blog.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>ADMIN - MA BAGNOLE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-black min-h-screen flex flex-col font-sans uppercase">

<header class="border-b-4 border-black p-6 bg-black text-white flex justify-between items-center">
    <h1 class="text-2xl font-black italic tracking-tighter">MB. ROOT_ACCESS</h1>
    <div class="flex items-center gap-6 text-[10px] font-black">
        <span>ADMIN : <?= htmlspecialchars($_SESSION['client_nom']) ?></span>
        <a href="logout.php" class="bg-red-600 px-3 py-1 border-2 border-red-600 hover:bg-white hover:text-red-600 transition">
            QUITTER
        </a>
    </div>
</header>

<div class="flex flex-col md:flex-row flex-grow">

    <aside class="w-full md:w-64 border-r-4 border-black p-6 space-y-2 bg-gray-50">
        <a href="admin_blog.php" class="block bg-black text-white p-3 font-black text-xs">VUE GLOBALE</a>
    </aside>

    <main class="flex-grow p-8">

        <h2 class="text-5xl font-black mb-12 italic underline decoration-8">CONSOLE ADMIN</h2>

        <section class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="border-4 border-black p-6 font-black">
                Articles <span class="block text-3xl"><?= $totalArticles ?></span>
            </div>
            <div class="border-4 border-black p-6 font-black">
                Commentaires <span class="block text-3xl"><?= $totalCommentaires ?></span>
            </div>
            <div class="border-4 border-black p-6 font-black">
                Soft deleted <span class="block text-3xl"><?= $commentairesSupprimes ?></span>
            </div>
        </section>

        <section class="border-4 border-black p-8 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] mb-12">

            <h3 class="text-3xl font-black italic mb-6">GESTION DES THÈMES</h3>

            <form method="POST" class="mb-10 grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="hidden" name="id_theme" value="<?= $editTheme->id_theme ?? '' ?>">

                <input type="text" name="titre_theme" required
                       value="<?= $editTheme->titre_theme ?? '' ?>"
                       placeholder="Titre"
                       class="border-4 border-black p-3 font-black">

                <input type="text" name="description_theme"
                       value="<?= $editTheme->description_theme ?? '' ?>"
                       placeholder="Description"
                       class="border-4 border-black p-3 font-black">

                <label class="flex items-center gap-2 font-black">
                    <input type="checkbox" name="actif" <?= isset($editTheme) && $editTheme->actif ? 'checked' : '' ?>>
                    Actif
                </label>

                <button name="save_theme"
                        class="bg-black text-white border-4 border-black px-4 font-black hover:bg-white hover:text-black transition">
                    ENREGISTRER
                </button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($themes as $t): ?>
                    <div class="border-4 border-black p-4 flex justify-between items-center">
                        <span class="font-black italic"><?= htmlspecialchars($t->titre_theme) ?></span>
                        <div class="flex gap-4 text-xs font-black">
                            <a href="?edit=<?= $t->id_theme ?>" class="underline">MODIFIER</a>
                            <a href="?toggle=<?= $t->id_theme ?>"
                               class="<?= $t->actif ? 'text-green-600' : 'text-red-600' ?> underline">
                               <?= $t->actif ? 'DÉSACTIVER' : 'ACTIVER' ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </section>

    </main>
</div>

</body>
</html>
