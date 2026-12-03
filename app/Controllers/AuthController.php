<?php

namespace App\Controllers;

class AuthController
{
    public function loginForm(): void
    {
        view('connexion', ['erreur' => null]);
    }

    public function login(): void
    {
        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify()) {
                $erreur = "Requête invalide. Rechargez la page.";
            } else {
                $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
                if ($_SESSION['login_attempts'] > 5) {
                    $erreur = "Trop de tentatives. Réessayez plus tard.";
                    sleep(2);
                } else {
                    $email = trim($_POST['email'] ?? '');
                    $mdp = $_POST['password'] ?? '';
                    $data = pdo()->prepare("SELECT * FROM users WHERE email = ?");
                    $data->execute([$email]);
                    $data = $data->fetch();

                    if ($data && password_verify($mdp, $data['mot_de_passe_hash'])) {
                        session_regenerate_id(true);
                        unset($_SESSION['login_attempts']);
                        $_SESSION['client_id'] = (int) $data['id'];
                        $_SESSION['client_nom'] = $data['nom'];
                        $_SESSION['client_role'] = $data['role'];
                        $_SESSION['role'] = $data['role'];
                        redirect($data['role'] === 'admin' ? '/admin' : '/dashboard');
                    }
                    $erreur = "Email ou mot de passe incorrect.";
                }
            }
        }

        view('connexion', ['erreur' => $erreur]);
    }

    public function registerForm(): void
    {
        view('inscription', ['erreur' => null, 'succes' => null]);
    }

    public function register(): void
    {
        $erreur = null;
        $succes = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify()) {
                $erreur = "Requête invalide. Rechargez la page.";
            } else {
                $nom = trim($_POST['nom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $mdp = $_POST['password'] ?? '';

                if ($nom === '' || $email === '' || $mdp === '') {
                    $erreur = "Tous les champs sont obligatoires.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $erreur = "Adresse email invalide.";
                } elseif (strlen($mdp) < 8) {
                    $erreur = "Le mot de passe doit contenir au moins 8 caractères.";
                } else {
                    $pdo = pdo();
                    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                    $check->execute([$email]);

                    if ($check->fetch()) {
                        $erreur = "Cet email est déjà utilisé.";
                    } else {
                        $insert = $pdo->prepare(
                            "INSERT INTO users (nom, email, mot_de_passe_hash, date_creation, role)
                             VALUES (?, ?, ?, ?, 'user')"
                        );
                        if ($insert->execute([$nom, $email, password_hash($mdp, PASSWORD_BCRYPT), date('Y-m-d')])) {
                            $succes = "Compte créé ! Vous pouvez vous connecter.";
                        } else {
                            $erreur = "Une erreur est survenue lors de l'inscription.";
                        }
                    }
                }
            }
        }

        view('inscription', ['erreur' => $erreur, 'succes' => $succes]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        redirect('/');
    }
}
