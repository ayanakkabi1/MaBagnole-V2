<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/app/helpers.php';

use App\Controllers\ArticleController;
use App\Controllers\AvisController;
use App\Controllers\AuthController;
use App\Controllers\BlogController;
use App\Controllers\CommentController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;
use App\Controllers\VehiculeController;
use App\Core\Router;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);

$router->get('/blog', [BlogController::class, 'index']);

$router->get('/article/nouveau', [ArticleController::class, 'createForm']);
$router->post('/article/nouveau', [ArticleController::class, 'store']);
$router->get('/article/{id}', [ArticleController::class, 'show']);

$router->get('/article/{articleId}/commentaire', [CommentController::class, 'createForm']);
$router->post('/article/{articleId}/commentaire', [CommentController::class, 'store']);

$router->get('/commentaire/{id}/modifier', [CommentController::class, 'editForm']);
$router->post('/commentaire/{id}/modifier', [CommentController::class, 'update']);
$router->post('/commentaire/supprimer', [CommentController::class, 'destroy']);

$router->get('/connexion', [AuthController::class, 'loginForm']);
$router->post('/connexion', [AuthController::class, 'login']);
$router->get('/inscription', [AuthController::class, 'registerForm']);
$router->post('/inscription', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/vehicules', [VehiculeController::class, 'index']);
$router->post('/vehicules', [VehiculeController::class, 'index']);
$router->get('/vehicule/{id}', [VehiculeController::class, 'show']);
$router->post('/vehicule/{id}', [VehiculeController::class, 'show']);
$router->get('/vehicule/{id}/modifier', [VehiculeController::class, 'editForm']);
$router->post('/vehicule/{id}/modifier', [VehiculeController::class, 'update']);
$router->post('/vehicule/{vehiculeId}/reservation/{reservationId}', [VehiculeController::class, 'updateReservationStatut']);
$router->post('/vehicule/{id}/avis', [AvisController::class, 'store']);
$router->get('/avis/{id}/modifier', [AvisController::class, 'editForm']);
$router->post('/avis/{id}/modifier', [AvisController::class, 'update']);
$router->post('/avis/supprimer', [AvisController::class, 'destroy']);

$router->get('/dashboard', [DashboardController::class, 'client']);
$router->get('/admin', [DashboardController::class, 'admin']);
$router->post('/admin', [DashboardController::class, 'admin']);

$router->dispatch();
