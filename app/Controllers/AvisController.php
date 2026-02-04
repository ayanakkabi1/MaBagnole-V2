<?php

namespace App\Controllers;

use Avis;
use Reservation;
use Vehicule;

class AvisController
{
    private function valider(int $vehiculeId): array
    {
        $note = (int) ($_POST['note'] ?? 0);
        $commentaire = trim($_POST['commentaire'] ?? '') ?: null;
        $erreurs = [];

        if ($note < 1 || $note > 5) {
            $erreurs[] = 'La note doit être entre 1 et 5.';
        }
        return [$note, $commentaire, $erreurs];
    }

    public function store(string $vehiculeId): void
    {
        require_auth();
        $pdo = pdo();
        $clientId = (int) $_SESSION['client_id'];
        $id = (int) $vehiculeId;

        $vehicule = Vehicule::trouverParId($pdo, $id);
        if (!$vehicule) {
            redirect('/vehicules');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            redirect('/vehicule/' . $id);
        }

        if (!Reservation::aDejaReserve($pdo, $clientId, $id)) {
            redirect('/vehicule/' . $id . '?avis=non_autorise');
        }

        [$note, $commentaire, $erreurs] = $this->valider($id);
        if ($erreurs) {
            redirect('/vehicule/' . $id . '?avis=erreur');
        }

        $existant = Avis::trouverParClientEtVehicule($pdo, $clientId, $id);
        if ($existant) {
            Avis::modifier($pdo, (int) $existant['id'], $note, $commentaire);
        } else {
            Avis::ajouter($pdo, $clientId, $id, $note, $commentaire);
        }

        redirect('/vehicule/' . $id . '?avis=ok');
    }

    public function editForm(string $id): void
    {
        require_auth();
        $avis = Avis::trouverParId(pdo(), (int) $id);
        if (!$avis || (int) $avis['id_client'] !== (int) $_SESSION['client_id']) {
            redirect('/dashboard');
        }
        view('avis_modifier', ['avis' => $avis, 'erreurs' => []]);
    }

    public function update(string $id): void
    {
        require_auth();
        $pdo = pdo();
        $avis = Avis::trouverParId($pdo, (int) $id);
        if (!$avis || (int) $avis['id_client'] !== (int) $_SESSION['client_id']
            || !csrf_verify() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/dashboard');
        }

        [, , $erreurs] = $this->valider((int) $avis['id_vehicule']);
        $note = (int) ($_POST['note'] ?? 0);
        $commentaire = trim($_POST['commentaire'] ?? '') ?: null;
        if (!$erreurs) {
            Avis::modifier($pdo, (int) $id, $note, $commentaire);
        }
        redirect('/vehicule/' . (int) $avis['id_vehicule']);
    }

    public function destroy(): void
    {
        require_auth();
        $pdo = pdo();
        $id = (int) ($_POST['id_avis'] ?? 0);
        $avis = Avis::trouverParId($pdo, $id);

        if ($avis && (int) $avis['id_client'] === (int) $_SESSION['client_id'] && csrf_verify()) {
            Avis::softDelete($pdo, $id);
        }
        redirect('/dashboard');
    }
}
