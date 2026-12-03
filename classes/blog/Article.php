<?php
namespace Blog;
use PDO;

class Article {

    private ?int $id_article;
    private int $id_theme;
    private int $id_client;
    private string $titre_article;
    private string $contenu;
    private ?string $tags;
    private ?string $date_publication;
    private bool $status;

    public function __construct(int $id_theme, int $id_client, string $titre_article, string $contenu, ?string $tags = null, bool $status = true, ?int $id_article = null) {
        $this->id_article = $id_article;
        $this->id_theme = $id_theme;
        $this->id_client = $id_client;
        $this->titre_article = $titre_article;
        $this->contenu = $contenu;
        $this->tags = $tags;
        $this->status = $status;
    }

    public function getIdArticle(): ?int { return $this->id_article; }
    public function getIdTheme(): int { return $this->id_theme; }
    public function getIdClient(): int { return $this->id_client; }
    public function getTitreArticle(): string { return $this->titre_article; }
    public function getContenu(): string { return $this->contenu; }
    public function getTags(): ?string { return $this->tags; }

    public static function listerParTheme(PDO $pdo, int $idTheme): array {
        $stmt = $pdo->prepare(
            "SELECT * FROM articles WHERE id_theme = :idTheme AND status = 1 ORDER BY date_publication DESC"
        );
        $stmt->execute(['idTheme' => $idTheme]);
        return $stmt->fetchAll();
    }

    public static function trouverParId(PDO $pdo, int $id): ?array {
        $stmt = $pdo->prepare(
            "SELECT a.*, t.titre_theme FROM articles a
             JOIN themes t ON a.id_theme = t.id_theme
             WHERE a.id_article = :id AND a.status = 1"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function rechercherParTitre(PDO $pdo, string $motCle): array {
        $stmt = $pdo->prepare(
            "SELECT a.*, t.titre_theme FROM articles a
             JOIN themes t ON a.id_theme = t.id_theme
             WHERE a.titre_article LIKE :motCle AND a.status = 1
             ORDER BY a.date_publication DESC"
        );
        $stmt->execute(['motCle' => '%' . $motCle . '%']);
        return $stmt->fetchAll();
    }

    public function insert(PDO $pdo): bool {
        $stmt = $pdo->prepare(
            "INSERT INTO articles (id_theme, id_client, titre_article, contenu, tags, date_publication, status)
             VALUES (:id_theme, :id_client, :titre_article, :contenu, :tags, NOW(), 1)"
        );
        return $stmt->execute([
            'id_theme' => $this->id_theme,
            'id_client' => $this->id_client,
            'titre_article' => $this->titre_article,
            'contenu' => $this->contenu,
            'tags' => $this->tags,
        ]);
    }

    public static function countAll(PDO $pdo)
    {
        return $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 1")->fetchColumn();
    }

    public static function countByTheme(PDO $pdo)
    {
        return $pdo->query(
            "SELECT t.titre_theme, COUNT(a.id_article) AS total
             FROM themes t
             LEFT JOIN articles a ON a.id_theme = t.id_theme AND a.status = 1
             GROUP BY t.id_theme"
        )->fetchAll();
    }
}
