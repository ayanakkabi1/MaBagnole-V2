<?php

function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . '/Views/' . $name . '.php';
}

function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . '/Views/partials/' . $name . '.php';
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function require_auth(): void
{
    if (!isset($_SESSION['client_id'])) {
        redirect('/connexion');
    }
}

function require_admin(): void
{
    require_auth();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        redirect('/connexion');
    }
}

function pdo(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = (new Database())->getPdo();
    }
    return $pdo;
}
