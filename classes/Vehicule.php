<?php

class Vehicule {
    private ?int $id;
    private string $modele;
    private string $immatriculation;
    private float $prixJour;
    private int $idCategorie;
    private bool $disponible;
    private int $idProprietaire;

    public function __construct(
        string $modele,
        string $immatriculation,
        float $prixJour,
        int $idCategorie,
        int $idProprietaire,
        bool $disponible = true,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->modele = $modele;
        $this->immatriculation = $immatriculation;
        $this->prixJour = $prixJour;
        $this->idCategorie = $idCategorie;
        $this->idProprietaire = $idProprietaire;
        $this->disponible = $disponible;
    }

    public function getId(): ?int { return $this->id; }
    public function getModele(): string { return $this->modele; }
    public function getImmatriculation(): string { return $this->immatriculation; }
    public function getPrixJour(): float { return $this->prixJour; }
    public function getIdCategorie(): int { return $this->idCategorie; }
    public function getIdProprietaire(): int { return $this->idProprietaire; }
    public function isDisponible(): bool { return $this->disponible; }

    private static function whereRecherche(?string $q, ?int $idCategorie): array {
        $sql = " FROM vehicules v
                 JOIN categories c ON v.id_categorie = c.id
                 JOIN users u ON v.id_proprietaire = u.id
                 WHERE 1=1";
        $params = [];
        if ($q !== null && $q !== '') {
            $sql .= " AND (v.modele LIKE :q OR v.immatriculation LIKE :q OR c.nom LIKE :q)";
            $params['q'] = '%' . $q . '%';
        }
        if ($idCategorie !== null && $idCategorie > 0) {
            $sql .= " AND v.id_categorie = :cat";
            $params['cat'] = $idCategorie;
        }
        return [$sql, $params];
    }

    public static function rechercher(PDO $pdo, ?string $q, ?int $idCategorie, int $limit, int $offset): array {
        [$from, $params] = self::whereRecherche($q, $idCategorie);
        $stmt = $pdo->prepare(
            "SELECT v.*, c.nom AS categorie_nom, c.description AS cat_desc, u.nom AS proprietaire_nom" . $from . "
             ORDER BY v.id DESC LIMIT :lim OFFSET :off"
        );
        foreach ($params as $k => $val) {
            $stmt->bindValue($k, $val);
        }
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue('off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function compterRecherche(PDO $pdo, ?string $q, ?int $idCategorie): int {
        [$from, $params] = self::whereRecherche($q, $idCategorie);
        $stmt = $pdo->prepare("SELECT COUNT(*)" . $from);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public static function listerCategories(PDO $pdo): array {
        return $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
    }

    public function modifier(PDO $pdo): bool {
        $stmt = $pdo->prepare(
            "UPDATE vehicules SET modele = :modele, immatriculation = :immat,
             prix_jour = :prix, id_categorie = :cat, disponible = :dispo
             WHERE id = :id"
        );
        return $stmt->execute([
            'modele' => $this->modele,
            'immat' => $this->immatriculation,
            'prix' => $this->prixJour,
            'cat' => $this->idCategorie,
            'dispo' => $this->disponible ? 1 : 0,
            'id' => $this->id,
        ]);
    }

    public static function countDisponibles(PDO $pdo): int {
        return (int) $pdo->query("SELECT COUNT(*) FROM vehicules WHERE disponible = 1")->fetchColumn();
    }

    public static function countTotal(PDO $pdo): int {
        return (int) $pdo->query("SELECT COUNT(*) FROM vehicules")->fetchColumn();
    }

    public static function listerPourUtilisateur(PDO $pdo, int $userId, bool $isAdmin): array {
        if ($isAdmin) {
            $stmt = $pdo->query(
                "SELECT v.*, c.nom AS categorie_nom, u.nom AS proprietaire_nom
                 FROM vehicules v
                 JOIN categories c ON v.id_categorie = c.id
                 JOIN users u ON v.id_proprietaire = u.id
                 ORDER BY v.id"
            );
        } else {
            $stmt = $pdo->prepare(
                "SELECT v.*, c.nom AS categorie_nom, u.nom AS proprietaire_nom
                 FROM vehicules v
                 JOIN categories c ON v.id_categorie = c.id
                 JOIN users u ON v.id_proprietaire = u.id
                 WHERE v.id_proprietaire = :uid
                 ORDER BY v.id"
            );
            $stmt->execute(['uid' => $userId]);
        }
        return $stmt->fetchAll();
    }

    public static function trouverParId(PDO $pdo, int $id): ?array {
        $stmt = $pdo->prepare(
            "SELECT v.*, c.nom AS categorie_nom, c.description AS cat_desc, u.nom AS proprietaire_nom
             FROM vehicules v
             JOIN categories c ON v.id_categorie = c.id
             JOIN users u ON v.id_proprietaire = u.id
             WHERE v.id = :id"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function ajouter(PDO $pdo): bool {
        $stmt = $pdo->prepare(
            "INSERT INTO vehicules (modele, immatriculation, prix_jour, id_categorie, disponible, id_proprietaire)
             VALUES (:modele, :immat, :prix, :cat, :dispo, :proprio)"
        );
        return $stmt->execute([
            'modele' => $this->modele,
            'immat' => $this->immatriculation,
            'prix' => $this->prixJour,
            'cat' => $this->idCategorie,
            'dispo' => $this->disponible ? 1 : 0,
            'proprio' => $this->idProprietaire,
        ]);
    }

    public static function supprimer(PDO $pdo, int $id, int $userId, bool $isAdmin): bool {
        if ($isAdmin) {
            $stmt = $pdo->prepare("DELETE FROM vehicules WHERE id = :id");
            return $stmt->execute(['id' => $id]);
        }
        $stmt = $pdo->prepare("DELETE FROM vehicules WHERE id = :id AND id_proprietaire = :uid");
        return $stmt->execute(['id' => $id, 'uid' => $userId]);
    }
}
