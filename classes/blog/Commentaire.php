<?php

namespace Blog;

use PDO;

class Commentaire
{
    private ?int $id_commentaire;
    private int $id_client;
    private int $id_article;
    private string $titre_com;
    private string $contenu_com;
    private ?string $date_commentaire;
    private bool $soft_deleted;

    public function __construct(
        int $id_client,
        int $id_article,
        string $titre_com,
        string $contenu_com,
        bool $soft_deleted = false,
        ?int $id_commentaire = null
    ) {
        $this->id_commentaire = $id_commentaire;
        $this->id_client = $id_client;
        $this->id_article = $id_article;
        $this->titre_com = $titre_com;
        $this->contenu_com = $contenu_com;
        $this->soft_deleted = $soft_deleted;
    }

    public function getIdCommentaire(): ?int { return $this->id_commentaire; }
    public function getIdClient(): int { return $this->id_client; }
    public function getIdArticle(): int { return $this->id_article; }
    public function getTitreCom(): string { return $this->titre_com; }
    public function getContenuCom(): string { return $this->contenu_com; }
    public function getDateCommentaire(): ?string { return $this->date_commentaire; }

    public static function listerParArticle(PDO $pdo, int $idArticle): array
    {
        $stmt = $pdo->prepare(
            "SELECT * FROM commentaires
             WHERE id_article = :id_article AND soft_deleted = 0
             ORDER BY date_commentaire DESC"
        );
        $stmt->execute(['id_article' => $idArticle]);
        return $stmt->fetchAll();
    }

    public function ajouter(PDO $pdo): bool
    {
        $stmt = $pdo->prepare(
            "INSERT INTO commentaires (id_client, id_article, titre_com, contenu_com, date_commentaire, soft_deleted)
             VALUES (:id_client, :id_article, :titre, :contenu, NOW(), 0)"
        );
        return $stmt->execute([
            'id_client' => $this->id_client,
            'id_article' => $this->id_article,
            'titre' => $this->titre_com,
            'contenu' => $this->contenu_com,
        ]);
    }

    public static function listerParClient(PDO $pdo, int $idClient): array
    {
        $stmt = $pdo->prepare(
            "SELECT * FROM commentaires
             WHERE id_client = :id_client AND soft_deleted = 0
             ORDER BY date_commentaire DESC"
        );
        $stmt->execute(['id_client' => $idClient]);
        return $stmt->fetchAll();
    }

    public static function findById(PDO $pdo, int $idCommentaire): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM commentaires WHERE id_commentaire = :id");
        $stmt->execute(['id' => $idCommentaire]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function modifier(PDO $pdo, int $idCommentaire, int $idClient, string $titreCom, string $contenuCom): bool
    {
        $stmt = $pdo->prepare(
            "UPDATE commentaires
             SET titre_com = :titre, contenu_com = :contenu
             WHERE id_commentaire = :id AND id_client = :client"
        );
        return $stmt->execute([
            'titre' => $titreCom,
            'contenu' => $contenuCom,
            'id' => $idCommentaire,
            'client' => $idClient,
        ]);
    }

    public static function softDelete(PDO $pdo, int $idCommentaire, int $idClient): bool
    {
        $stmt = $pdo->prepare(
            "UPDATE commentaires
             SET soft_deleted = 1
             WHERE id_commentaire = :id AND id_client = :client"
        );
        return $stmt->execute(['id' => $idCommentaire, 'client' => $idClient]);
    }

    public static function countAll(PDO $pdo)
    {
        return $pdo->query("SELECT COUNT(*) FROM commentaires WHERE soft_deleted = 0")->fetchColumn();
    }

    public static function countSoftDeleted(PDO $pdo)
    {
        return $pdo->query("SELECT COUNT(*) FROM commentaires WHERE soft_deleted = 1")->fetchColumn();
    }
}
