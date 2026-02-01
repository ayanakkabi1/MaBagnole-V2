<?php

class Categorie {
    public static function listerTous(PDO $pdo): array {
        return $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM vehicules v WHERE v.id_categorie = c.id) AS nb_vehicules
                            FROM categories c ORDER BY c.nom")->fetchAll();
    }

    public static function trouverParId(PDO $pdo, int $id): ?array {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function ajouter(PDO $pdo, string $nom, ?string $description): bool {
        $stmt = $pdo->prepare("INSERT INTO categories (nom, description) VALUES (:nom, :desc)");
        return $stmt->execute(['nom' => $nom, 'desc' => $description]);
    }

    public static function modifier(PDO $pdo, int $id, string $nom, ?string $description): bool {
        $stmt = $pdo->prepare("UPDATE categories SET nom = :nom, description = :desc WHERE id = :id");
        return $stmt->execute(['nom' => $nom, 'desc' => $description, 'id' => $id]);
    }

    public static function countVehicules(PDO $pdo, int $id): int {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM vehicules WHERE id_categorie = :id");
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public static function supprimer(PDO $pdo, int $id): bool {
        if (self::countVehicules($pdo, $id) > 0) {
            return false;
        }
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
