<?php

namespace App\Controllers;

use Avis;
use Categorie;
use PDO;
use PDOException;
use Reservation;
use Vehicule;

class VehiculeController
{
    private const PAR_PAGE = 6;

    public function index(): void
    {
        require_auth();
        $pdo = pdo();
        $userId = (int) $_SESSION['client_id'];
        $isAdmin = ($_SESSION['role'] ?? '') === 'admin';

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify()) {
                $erreurs[] = 'Requête invalide. Rechargez la page.';
            } elseif (isset($_POST['delete_vehicule'])) {
                Vehicule::supprimer($pdo, (int) $_POST['delete_vehicule'], $userId, $isAdmin);
                redirect('/vehicules');
            } elseif (isset($_POST['add_vehicule'])) {
                $modele = trim($_POST['modele'] ?? '');
                $immat = strtoupper(trim($_POST['immatriculation'] ?? ''));
                $prix = (float) ($_POST['prix_jour'] ?? 0);
                $idCat = (int) ($_POST['id_categorie'] ?? 0);
                $disponible = isset($_POST['disponible']) ? 1 : 0;

                if ($modele === '' || $immat === '' || $prix <= 0 || $idCat <= 0) {
                    $erreurs[] = 'Tous les champs sont obligatoires (prix > 0).';
                } else {
                    $vehicule = new Vehicule($modele, $immat, $prix, $idCat, $userId, (bool) $disponible);
                    try {
                        if ($vehicule->ajouter($pdo)) {
                            redirect('/vehicules');
                        }
                        $erreurs[] = "Erreur lors de l'ajout du véhicule.";
                    } catch (PDOException $e) {
                        $erreurs[] = 'Immatriculation déjà utilisée.';
                    }
                }
            } elseif ($isAdmin && isset($_POST['bulk_vehicules'])) {
                $this->bulkVehicules($pdo);
                redirect('/vehicules');
            }
        }

        $q = trim($_GET['q'] ?? '') ?: null;
        $idCategorie = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $total = Vehicule::compterRecherche($pdo, $q, $idCategorie);
        $pages = max(1, (int) ceil($total / self::PAR_PAGE));
        $page = min($page, $pages);
        $vehicules = Vehicule::rechercher($pdo, $q, $idCategorie, self::PAR_PAGE, ($page - 1) * self::PAR_PAGE);

        view('vehicules', [
            'vehicules' => $vehicules,
            'categories' => Vehicule::listerCategories($pdo),
            'erreurs' => $erreurs,
            'isAdmin' => $isAdmin,
            'userId' => $userId,
            'userNom' => $_SESSION['client_nom'] ?? 'UTILISATEUR',
            'q' => $q,
            'idCategorie' => $idCategorie,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
        ]);
    }

    private function bulkVehicules(PDO $pdo): void
    {
        $lignes = preg_split('/\r?\n/', (string) ($_POST['bulk_data'] ?? ''));
        $ok = 0;
        $ko = 0;
        foreach ($lignes as $ligne) {
            $parts = array_map('trim', explode('|', $ligne));
            if (count($parts) < 4 || $parts[0] === '' || $parts[1] === '' || !is_numeric($parts[2]) || !is_numeric($parts[3])) {
                if (trim($ligne) !== '') {
                    $ko++;
                }
                continue;
            }
            $stmt = $pdo->prepare(
                "INSERT INTO vehicules (modele, immatriculation, prix_jour, id_categorie, disponible, id_proprietaire)
                 VALUES (?, ?, ?, ?, 1, ?)"
            );
            try {
                $stmt->execute([$parts[0], strtoupper($parts[1]), (float) $parts[2], (int) $parts[3], (int) $_SESSION['client_id']]);
                $ok++;
            } catch (PDOException $e) {
                $ko++;
            }
        }
        $_SESSION['flash_bulk'] = "$ok véhicule(s) ajouté(s), $ko ligne(s) ignorée(s).";
    }

    public function editForm(string $id): void
    {
        $this->guardEdition((int) $id);
        $v = Vehicule::trouverParId(pdo(), (int) $id);
        view('vehicule_edit', [
            'v' => $v,
            'categories' => Vehicule::listerCategories(pdo()),
            'erreurs' => [],
        ]);
    }

    public function update(string $id): void
    {
        $this->guardEdition((int) $id);
        $pdo = pdo();
        $v = Vehicule::trouverParId($pdo, (int) $id);

        $erreurs = [];
        $modele = trim($_POST['modele'] ?? '');
        $immat = strtoupper(trim($_POST['immatriculation'] ?? ''));
        $prix = (float) ($_POST['prix_jour'] ?? 0);
        $idCat = (int) ($_POST['id_categorie'] ?? 0);
        $disponible = isset($_POST['disponible']) ? 1 : 0;

        if ($modele === '' || $immat === '' || $prix <= 0 || $idCat <= 0) {
            $erreurs[] = 'Tous les champs sont obligatoires (prix > 0).';
        } else {
            $vehicule = new Vehicule($modele, $immat, $prix, $idCat, (int) $v['id_proprietaire'], (bool) $disponible, (int) $id);
            try {
                $vehicule->modifier($pdo);
                redirect('/vehicule/' . (int) $id);
            } catch (PDOException $e) {
                $erreurs[] = 'Immatriculation déjà utilisée.';
            }
        }
        view('vehicule_edit', [
            'v' => array_merge($v, ['modele' => $modele, 'immatriculation' => $immat, 'prix_jour' => $prix, 'id_categorie' => $idCat, 'disponible' => $disponible]),
            'categories' => Vehicule::listerCategories($pdo),
            'erreurs' => $erreurs,
        ]);
    }

    private function guardEdition(int $id): void
    {
        require_auth();
        $v = Vehicule::trouverParId(pdo(), $id);
        $isOwner = $v && ((int) $v['id_proprietaire'] === (int) $_SESSION['client_id']
            || ($_SESSION['role'] ?? '') === 'admin');
        if (!$isOwner) {
            redirect('/vehicules');
        }
    }

    public function show(string $id): void
    {
        $v = Vehicule::trouverParId(pdo(), (int) $id);
        if (!$v) {
            redirect('/vehicules');
        }

        $erreurs = [];
        $succes = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserver'])) {
            if (!isset($_SESSION['client_id'])) {
                redirect('/connexion');
            }
            if (!csrf_verify()) {
                $erreurs[] = 'Requête invalide. Rechargez la page.';
            } else {
                $debut = $_POST['date_debut'] ?? '';
                $fin = $_POST['date_fin'] ?? '';
                $ld = trim($_POST['lieu_depart'] ?? '') ?: null;
                $lr = trim($_POST['lieu_retour'] ?? '') ?: null;

                $d1 = \DateTime::createFromFormat('Y-m-d', $debut);
                $d2 = \DateTime::createFromFormat('Y-m-d', $fin);

                if (!$d1 || !$d2 || $d1 >= $d2) {
                    $erreurs[] = 'Dates invalides (la fin doit être après le début).';
                } elseif ($d1 < new \DateTime('today')) {
                    $erreurs[] = 'La date de début ne peut pas être dans le passé.';
                } elseif (!$v['disponible']) {
                    $erreurs[] = 'Ce véhicule est actuellement indisponible.';
                } elseif (Reservation::conflitDates(pdo(), (int) $id, $debut, $fin)) {
                    $erreurs[] = 'Ce véhicule est déjà réservé sur ces dates.';
                } else {
                    $reservation = new Reservation((int) $_SESSION['client_id'], (int) $id, $debut, $fin, $ld, $lr);
                    if ($reservation->ajouter(pdo())) {
                        $succes = true;
                    } else {
                        $erreurs[] = "Erreur lors de la réservation.";
                    }
                }
            }
        }

        $pdo = pdo();
        $reservations = Reservation::listerParVehicule($pdo, (int) $id);
        $avis = Avis::listerParVehicule($pdo, (int) $id);
        $moyenneAvis = Avis::moyenne($pdo, (int) $id);
        $isLoggedIn = isset($_SESSION['client_id']);
        $monAvis = $isLoggedIn ? Avis::trouverParClientEtVehicule($pdo, (int) $_SESSION['client_id'], (int) $id) : null;
        $peutNoter = $isLoggedIn && Reservation::aDejaReserve($pdo, (int) $_SESSION['client_id'], (int) $id);
        $isOwner = $isLoggedIn
            && (((int) $v['id_proprietaire'] === (int) $_SESSION['client_id'])
                || ($_SESSION['role'] ?? '') === 'admin');

        view('details', [
            'v' => $v,
            'reservations' => $reservations,
            'avis' => $avis,
            'moyenneAvis' => $moyenneAvis,
            'monAvis' => $monAvis,
            'peutNoter' => $peutNoter,
            'avisMessage' => $_GET['avis'] ?? null,
            'erreurs' => $erreurs,
            'succes' => $succes,
            'isLoggedIn' => $isLoggedIn,
            'isOwner' => $isOwner,
        ]);
    }

    public function updateReservationStatut(string $vehiculeId, string $reservationId): void
    {
        require_auth();
        $pdo = pdo();
        $vehicule = Vehicule::trouverParId($pdo, (int) $vehiculeId);
        if (!$vehicule) {
            redirect('/vehicules');
        }

        $isOwner = ((int) $vehicule['id_proprietaire'] === (int) $_SESSION['client_id'])
            || ($_SESSION['role'] ?? '') === 'admin';
        if (!$isOwner || !csrf_verify() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/vehicule/' . (int) $vehiculeId);
        }

        $statut = $_POST['statut'] ?? '';
        if (in_array($statut, ['en_attente', 'confirmee', 'annulee'], true)) {
            // La réservation doit appartenir à ce véhicule
            $check = $pdo->prepare("SELECT id FROM reservations WHERE id = ? AND id_vehicule = ?");
            $check->execute([(int) $reservationId, (int) $vehiculeId]);
            if ($check->fetch()) {
                Reservation::updateStatut($pdo, (int) $reservationId, $statut);
            }
        }

        redirect('/vehicule/' . (int) $vehiculeId);
    }
}
