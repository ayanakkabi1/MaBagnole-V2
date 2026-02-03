<?php

namespace App\Controllers;

use Blog\Article;
use Blog\Commentaire;

class CommentController
{
    public function createForm(string $articleId): void
    {
        require_auth();
        $id = (int) $articleId;
        $article = Article::trouverParId(pdo(), $id);
        if (!$article) {
            redirect('/blog');
        }
        view('ajout_commentaire', ['article' => $article, 'idArticle' => $id, 'erreurs' => []]);
    }

    public function store(string $articleId): void
    {
        require_auth();
        $pdo = pdo();
        $id = (int) $articleId;
        $article = Article::trouverParId($pdo, $id);
        if (!$article) {
            redirect('/blog');
        }

        $erreurs = [];
        if (!csrf_verify()) {
            $erreurs[] = 'Requête invalide. Rechargez la page.';
        }

        $titre = trim($_POST['titre_com'] ?? '');
        $contenu = trim($_POST['contenu_com'] ?? '');
        if ($titre === '') {
            $erreurs[] = 'Le titre est obligatoire';
        }
        if ($contenu === '') {
            $erreurs[] = 'Le contenu est obligatoire';
        }

        if (empty($erreurs)) {
            $comm = new Commentaire((int) $_SESSION['client_id'], $id, $titre, $contenu);
            if ($comm->ajouter($pdo)) {
                redirect('/article/' . $id);
            }
            $erreurs[] = "Erreur lors de l'ajout du commentaire.";
        }

        view('ajout_commentaire', ['article' => $article, 'idArticle' => $id, 'erreurs' => $erreurs]);
    }

    public function editForm(string $id): void
    {
        require_auth();
        $com = Commentaire::findById(pdo(), (int) $id);
        $this->authorize($com);
        view('modifier_commentaire', ['com' => $com, 'idCom' => (int) $id, 'erreurs' => []]);
    }

    public function update(string $id): void
    {
        require_auth();
        $pdo = pdo();
        $clientId = (int) $_SESSION['client_id'];
        $com = Commentaire::findById($pdo, (int) $id);
        $this->authorize($com);

        $erreurs = [];
        if (!csrf_verify()) {
            $erreurs[] = 'Requête invalide. Rechargez la page.';
        }

        $titre = trim($_POST['titre_com'] ?? '');
        $contenu = trim($_POST['contenu_com'] ?? '');
        if ($titre === '' || $contenu === '') {
            $erreurs[] = 'Tous les champs sont obligatoires';
        }

        if (empty($erreurs) && Commentaire::modifier($pdo, (int) $id, $clientId, $titre, $contenu)) {
            redirect('/dashboard');
        }
        if (empty($erreurs)) {
            $erreurs[] = "Erreur lors de la modification du commentaire.";
        }

        view('modifier_commentaire', ['com' => $com, 'idCom' => (int) $id, 'erreurs' => $erreurs]);
    }

    public function destroy(): void
    {
        require_auth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify() && isset($_POST['id_commentaire'])) {
            Commentaire::softDelete(pdo(), (int) $_POST['id_commentaire'], (int) $_SESSION['client_id']);
        }
        redirect('/dashboard');
    }

    private function authorize(?array $com): void
    {
        if (!$com || (int) $com['id_client'] !== (int) $_SESSION['client_id'] || (int) $com['soft_deleted'] === 1) {
            redirect('/dashboard');
        }
    }
}
