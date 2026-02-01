<?php

class Avis {
    public static function listerParVehicule(PDO $pdo, int $idVehicule): array {
        $stmt = $pdo->prepare(
            "SELECT a.*, u.nom AS client_nom
             FROM avis a
             JOIN users u ON a.id_client = u.id
             WHERE a.id_vehicule = :vehicule AND a.soft_deleted = 0
             ORDER BY a.date_avis DESC"
        );
        $stmt->execute(['vehicule' => $idVehicule]);
        return $stmt->fetchAll();
    }

    public static function listerParClient(PDO $pdo, int $idClient): array {
        $stmt = $pdo->prepare(
            "SELECT a.*, v.modele, v.immatriculation
             FROM avis a
             JOIN vehicules v ON a.id_vehicule = v.id
             WHERE a.id_client = :client AND a.soft_deleted = 0
             ORDER BY a.date_avis DESC"
        );
        $stmt->execute(['client' => $idClient]);
        return $stmt->fetchAll();
    }

    public static function trouverParId(PDO $pdo, int $id): ?array {
        $stmt = $pdo->prepare(
            "SELECT * FROM avis WHERE id = :id AND soft_deleted = 0"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function trouverParClientEtVehicule(PDO $pdo, int $idClient, int $idVehicule): ?array {
        $stmt = $pdo->prepare(
            "SELECT * FROM avis WHERE id_client = :client AND id_vehicule = :vehicule AND soft_deleted = 0"
        );
        $stmt->execute(['client' => $idClient, 'vehicule' => $idVehicule]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function ajouter(PDO $pdo, int $idClient, int $idVehicule, int $note, ?string $commentaire): bool {
        $stmt = $pdo->prepare(
            "INSERT INTO avis (id_client, id_vehicule, note, commentaire)
             VALUES (:client, :vehicule, :note, :commentaire)"
        );
        return $stmt->execute([
            'client' => $idClient,
            'vehicule' => $idVehicule,
            'note' => $note,
            'commentaire' => $commentaire,
        ]);
    }

    public static function modifier(PDO $pdo, int $id, int $note, ?string $commentaire): bool {
        $stmt = $pdo->prepare(
            "UPDATE avis SET note = :note, commentaire = :commentaire WHERE id = :id AND soft_deleted = 0"
        );
        return $stmt->execute(['note' => $note, 'commentaire' => $commentaire, 'id' => $id]);
    }

    public static function softDelete(PDO $pdo, int $id): bool {
        $stmt = $pdo->prepare("UPDATE avis SET soft_deleted = 1 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function moyenne(PDO $pdo, int $idVehicule): ?float {
        $stmt = $pdo->prepare(
            "SELECT AVG(note) FROM avis WHERE id_vehicule = :vehicule AND soft_deleted = 0"
        );
        $stmt->execute(['vehicule' => $idVehicule]);
        $avg = $stmt->fetchColumn();
        return $avg === false || $avg === null ? null : round((float) $avg, 1);
    }

    public static function countTotal(PDO $pdo): int {
        return (int) $pdo->query("SELECT COUNT(*) FROM avis WHERE soft_deleted = 0")->fetchColumn();
    }
}
