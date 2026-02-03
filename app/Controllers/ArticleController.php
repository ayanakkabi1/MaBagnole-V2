<?php

namespace App\Controllers;

use Blog\Article;
use Blog\Commentaire;
use Blog\Theme;

class ArticleController
{
    public function show(string $id): void
    {
        $article = Article::trouverParId(pdo(), (int) $id);
        if (!$article) {
            redirect('/blog');
        }
        $commentaires = Commentaire::listerParArticle(pdo(), (int) $id);
        view('article', ['article' => $article, 'commentaires' => $commentaires]);
    }

    public function createForm(): void
    {
        require_auth();
        $listTheme = Theme::listerTousActifs(pdo());
        $erreurs = [];
        view('ajout_article', ['listTheme' => $listTheme, 'erreurs' => $erreurs, 'success' => false]);
    }

    public function store(): void
    {
        require_auth();
        $pdo = pdo();
        $listTheme = Theme::listerTousActifs($pdo);
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            $erreurs[] = "Requête invalide. Rechargez la page.";
        } else {
            $titre = trim($_POST['titre_article'] ?? '');
            $contenu = trim($_POST['contenu'] ?? '');
            $idTheme = (int) ($_POST['id_theme'] ?? 0);
            $tags = trim($_POST['tags'] ?? '') ?: null;

            if ($titre === '') {
                $erreurs[] = "Le titre est obligatoire.";
            }
            if ($idTheme === 0) {
                $erreurs[] = "Le thème est obligatoire.";
            }
            if ($contenu === '') {
                $erreurs[] = "Le contenu est obligatoire.";
            }

            if (empty($erreurs)) {
                $article = new Article($idTheme, (int) $_SESSION['client_id'], $titre, $contenu, $tags);
                try {
                    if ($article->insert($pdo)) {
                        redirect('/dashboard');
                    }
                    $erreurs[] = "Erreur lors de l'ajout de l'article.";
                } catch (\PDOException $e) {
                    $erreurs[] = "Erreur lors de l'ajout de l'article.";
                }
            }
        }

        view('ajout_article', ['listTheme' => $listTheme, 'erreurs' => $erreurs, 'success' => false]);
    }
}
