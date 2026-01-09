<?php
namespace Blog;
use PDO;

class Theme{
    private $id_theme;
    private $titre_theme;
    private $description_theme;
    private $actif;
    private $pdo;
    public function __construct($titre_theme, $description_theme,$actif = true)
    {
        $this->titre_theme=$titre_theme;
        $this->description_theme=$description_theme;
        $this->actif=$actif;
    }
    public function __get($att)
    {
         if (property_exists($this, $att)) {
            return $this->$att;
        }
        return null;
    }
    public function __set($att, $value){
          if (!property_exists($this, $att)) {
            return false;
        }
        if ($att === 'actif') {
            $value = (bool) $value;
        }

        $this->$att = $value;
    }
    
    public static function listerTousActifs(PDO $pdo){
        $sql="SELECT * FROM themes where actif=1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getById(PDO $pdo, int $id)
    {
        $sql = "SELECT * FROM themes WHERE id_theme = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public static function create(PDO $pdo, string $titre, string $description, int $actif)
    {
        $sql = "INSERT INTO themes (titre_theme, description_theme, actif)
                VALUES (:titre, :description, :actif)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'titre' => $titre,
            'description' => $description,
            'actif' => $actif
        ]);
    }

    public static function update(PDO $pdo, int $id, string $titre, string $description, int $actif)
    {
        $sql = "UPDATE themes 
                SET titre_theme = :titre,
                    description_theme = :description,
                    actif = :actif
                WHERE id_theme = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'titre' => $titre,
            'description' => $description,
            'actif' => $actif
        ]);
    }

    public static function toggle(PDO $pdo, int $id)
    {
        $sql = "UPDATE themes SET actif = NOT actif WHERE id_theme = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}
?>