<?php

class Reservation {
    private ?int $id;
    private int $idClient;
    private int $idVehicule;
    private string $dateDebut;
    private string $dateFin;
    private ?string $lieuDepart;
    private ?string $lieuRetour;
    private string $statut;

    public function __construct(
        int $idClient,
        int $idVehicule,
        string $dateDebut,
        string $dateFin,
        ?string $lieuDepart = null,
        ?string $lieuRetour = null,
        string $statut = 'en_attente',
        ?int $id = null
    ) {
        $this->id = $id;
        $this->idClient = $idClient;
        $this->idVehicule = $idVehicule;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
        $this->lieuDepart = $lieuDepart;
        $this->lieuRetour = $lieuRetour;
        $this->statut = $statut;
    }

    public function getId(): ?int { return $this->id; }
    public function getIdClient(): int { return $this->idClient; }
    public function getIdVehicule(): int { return $this->idVehicule; }
    public function getDateDebut(): string { return $this->dateDebut; }
    public function getDateFin(): string { return $this->dateFin; }
    public function getStatut(): string { return $this->statut; }

    public function ajouter(PDO $pdo): bool {
        $stmt = $pdo->prepare(
            "INSERT INTO reservations (id_client, id_vehicule, date_debut, date_fin, lieu_depart, lieu_retour, statut)
             VALUES (:client, :vehicule, :debut, :fin, :ld, :lr, :statut)"
        );
        return $stmt->execute([
            'client' => $this->idClient,
            'vehicule' => $this->idVehicule,
            'debut' => $this->dateDebut,
            'fin' => $this->dateFin,
            'ld' => $this->lieuDepart,
            'lr' => $this->lieuRetour,
            'statut' => $this->statut,
        ]);
    }

    public static function listerParClient(PDO $pdo, int $idClient): array {
        $stmt = $pdo->prepare(
            "SELECT r.*, v.modele, v.immatriculation
             FROM reservations r
             JOIN vehicules v ON r.id_vehicule = v.id
             WHERE r.id_client = :client
             ORDER BY r.date_debut DESC"
        );
        $stmt->execute(['client' => $idClient]);
        return $stmt->fetchAll();
    }

    public static function conflitDates(PDO $pdo, int $idVehicule, string $debut, string $fin, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM reservations
                WHERE id_vehicule = :vehicule
                AND statut != 'annulee'
                AND date_debut <= :fin AND date_fin >= :debut";
        $params = ['vehicule' => $idVehicule, 'debut' => $debut, 'fin' => $fin];
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude";
            $params['exclude'] = $excludeId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function updateStatut(PDO $pdo, int $id, string $statut): bool
    {
        $stmt = $pdo->prepare("UPDATE reservations SET statut = :statut WHERE id = :id");
        return $stmt->execute(['statut' => $statut, 'id' => $id]);
    }

    public static function aDejaReserve(PDO $pdo, int $idClient, int $idVehicule): bool
    {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM reservations
             WHERE id_client = :client AND id_vehicule = :vehicule AND statut != 'annulee'"
        );
        $stmt->execute(['client' => $idClient, 'vehicule' => $idVehicule]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function listerToutes(PDO $pdo): array {
        return $pdo->query(
            "SELECT r.*, v.modele, v.immatriculation, u.nom AS client_nom
             FROM reservations r
             JOIN vehicules v ON r.id_vehicule = v.id
             JOIN users u ON r.id_client = u.id
             ORDER BY r.id DESC"
        )->fetchAll();
    }

    public static function countTotal(PDO $pdo): int {
        return (int) $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
    }

    public static function countByStatut(PDO $pdo, string $statut): int {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE statut = :statut");
        $stmt->execute(['statut' => $statut]);
        return (int) $stmt->fetchColumn();
    }

    public static function listerParVehicule(PDO $pdo, int $idVehicule): array {
        $stmt = $pdo->prepare(
            "SELECT r.*, u.nom AS client_nom
             FROM reservations r
             JOIN users u ON r.id_client = u.id
             WHERE r.id_vehicule = :vehicule
             ORDER BY r.date_debut DESC"
        );
        $stmt->execute(['vehicule' => $idVehicule]);
        return $stmt->fetchAll();
    }
}
