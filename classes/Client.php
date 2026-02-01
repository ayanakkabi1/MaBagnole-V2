<?php
class Client extends user{
    public function __construct(int $id, string $nom, string $email, string $motDePasseHash, string $role)
    {
        return parent::__construct($id, $nom, $email, $motDePasseHash, $role);
    }
}
?>