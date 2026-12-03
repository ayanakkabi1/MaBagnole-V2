<?php

namespace App\Controllers;

use Avis;
use Blog\Article;
use Blog\Commentaire;
use Blog\Theme;
use Categorie;
use Reservation;
use Vehicule;

class DashboardController
{
    public function client(): void
    {
        require_auth();
        $pdo = pdo();
        $clientId = (int) $_SESSION['client_id'];

        view('dashboard_client', [
            'commentaires' => Commentaire::listerParClient($pdo, $clientId),
            'reservations' => Reservation::listerParClient($pdo, $clientId),
            'avis' => Avis::listerParClient($pdo, $clientId),
        ]);
    }

    public function admin(): void
    {
        require_admin();
        $pdo = pdo();

        $editTheme = null;
        if (isset($_GET['edit'])) {
            $editTheme = Theme::getById($pdo, (int) $_GET['edit']);
        }
        $editCategorie = null;
        if (isset($_GET['edit_cat'])) {
            $editCategorie = Categorie::trouverParId($pdo, (int) $_GET['edit_cat']);
        }

        if (isset($_POST['save_theme'])) {
            if (csrf_verify()) {
                $titre = trim($_POST['titre_theme'] ?? '');
                $description = trim($_POST['description_theme'] ?? '');
                $actif = isset($_POST['actif']) ? 1 : 0;

                if ($titre !== '') {
                    if (!empty($_POST['id_theme'])) {
                        Theme::update($pdo, (int) $_POST['id_theme'], $titre, $description, $actif);
                    } else {
                        Theme::create($pdo, $titre, $description, $actif);
                    }
                }
            }
            redirect('/admin');
        }

        if (isset($_POST['toggle_theme'])) {
            if (csrf_verify()) {
                Theme::toggle($pdo, (int) $_POST['toggle_theme']);
            }
            redirect('/admin');
        }

        $flash = null;
        if (isset($_POST['save_categorie']) && csrf_verify()) {
            $nom = trim($_POST['nom'] ?? '');
            $desc = trim($_POST['description'] ?? '') ?: null;
            if ($nom !== '') {
                if (!empty($_POST['id_categorie'])) {
                    Categorie::modifier($pdo, (int) $_POST['id_categorie'], $nom, $desc);
                } else {
                    Categorie::ajouter($pdo, $nom, $desc);
                }
            }
            redirect('/admin');
        }

        if (isset($_POST['delete_categorie']) && csrf_verify()) {
            if (!Categorie::supprimer($pdo, (int) $_POST['delete_categorie'])) {
                $flash = 'Impossible : des véhicules utilisent cette catégorie.';
            }
            redirect('/admin' . ($flash ? '?flash=' . urlencode($flash) : ''));
        }

        if (isset($_POST['bulk_categories']) && csrf_verify()) {
            $ok = 0;
            $ko = 0;
            foreach (preg_split('/\r?\n/', (string) ($_POST['bulk_data'] ?? '')) as $ligne) {
                $parts = array_map('trim', explode('|', $ligne));
                if (count($parts) >= 1 && $parts[0] !== '') {
                    Categorie::ajouter($pdo, $parts[0], $parts[1] ?? null);
                    $ok++;
                } elseif (trim($ligne) !== '') {
                    $ko++;
                }
            }
            redirect('/admin?flash=' . urlencode("$ok catégorie(s) ajoutée(s), $ko ligne(s) ignorée(s)."));
        }

        view('dashboard_admin', [
            'themes' => Theme::listerTousActifs($pdo),
            'totalArticles' => Article::countAll($pdo),
            'totalCommentaires' => Commentaire::countAll($pdo),
            'commentairesSupprimes' => Commentaire::countSoftDeleted($pdo),
            'editTheme' => $editTheme,
            'editCategorie' => $editCategorie,
            'categories' => Categorie::listerTous($pdo),
            'reservations' => Reservation::listerToutes($pdo),
            'stats' => [
                'vehicules' => Vehicule::countTotal($pdo),
                'vehicules_disponibles' => Vehicule::countDisponibles($pdo),
                'reservations' => Reservation::countTotal($pdo),
                'reservations_confirmees' => Reservation::countByStatut($pdo, 'confirmee'),
                'avis' => Avis::countTotal($pdo),
                'clients' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
            ],
            'flash' => $_GET['flash'] ?? null,
        ]);
    }
}
