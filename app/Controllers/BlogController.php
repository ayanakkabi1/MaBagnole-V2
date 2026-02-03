<?php

namespace App\Controllers;

use Blog\Theme;

class BlogController
{
    public function index(): void
    {
        $idTheme = isset($_GET['theme']) ? (int) $_GET['theme'] : null;
        $recherche = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $parPage = 6;

        $articles = [];
        $listTheme = [];
        $erreur = null;
        $totalPages = 1;

        try {
            $pdo = pdo();
            $listTheme = Theme::listerTousActifs($pdo);

            $where = "WHERE a.status = 1";
            $params = [];

            if ($idTheme) {
                $where .= " AND a.id_theme = :id_theme";
                $params['id_theme'] = $idTheme;
            }
            if ($recherche !== '') {
                $where .= " AND (a.titre_article LIKE :search OR a.contenu LIKE :search)";
                $params['search'] = "%$recherche%";
            }

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles a $where");
            $stmt->execute($params);
            $total = (int) $stmt->fetchColumn();
            $totalPages = max(1, (int) ceil($total / $parPage));
            $page = min($page, $totalPages);
            $offset = ($page - 1) * $parPage;

            $stmt = $pdo->prepare(
                "SELECT a.*, t.titre_theme
                 FROM articles a
                 JOIN themes t ON a.id_theme = t.id_theme
                 $where
                 ORDER BY a.date_publication DESC
                 LIMIT $parPage OFFSET $offset"
            );
            $stmt->execute($params);
            $articles = $stmt->fetchAll();
        } catch (\Exception $e) {
            $erreur = "Système hors ligne.";
        }

        view('blog', [
            'articles' => $articles,
            'listTheme' => $listTheme,
            'idTheme' => $idTheme,
            'recherche' => $recherche,
            'page' => $page,
            'totalPages' => $totalPages,
            'erreur' => $erreur,
        ]);
    }
}
