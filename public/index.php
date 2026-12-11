<?php

declare(strict_types=1);
use App\Controller\TrajetController;
use App\Controller\AuthController;
use App\Controller\HomeController;
use App\Core\Router;
use App\Controller\AdminController;

// Chargement automatique des classes
require_once __DIR__ . '/../vendor/autoload.php';

// Démarrage de la session (garde l'utilisateur connecté d'une page à l'autre)
session_start();

$router = new Router();

// Routes de l'application
$router->get('/', HomeController::class, 'index');
$router->get('/connexion', AuthController::class, 'showLogin');
$router->post('/connexion', AuthController::class, 'login');
$router->get('/deconnexion', AuthController::class, 'logout');
$router->get('/trajets/creer', TrajetController::class, 'showCreate');
$router->post('/trajets/creer', TrajetController::class, 'store');
$router->get('/trajets/modifier', TrajetController::class, 'showEdit');
$router->post('/trajets/modifier', TrajetController::class, 'update');
$router->post('/trajets/supprimer', TrajetController::class, 'delete');


// Administration
$router->get('/admin', AdminController::class, 'dashboard');
$router->get('/admin/utilisateurs', AdminController::class, 'users');
$router->get('/admin/agences', AdminController::class, 'agences');
$router->get('/admin/agences/creer', AdminController::class, 'showAgenceCreate');
$router->post('/admin/agences/creer', AdminController::class, 'storeAgence');
$router->get('/admin/agences/modifier', AdminController::class, 'showAgenceEdit');
$router->post('/admin/agences/modifier', AdminController::class, 'updateAgence');
$router->post('/admin/agences/supprimer', AdminController::class, 'deleteAgence');
$router->get('/admin/trajets', AdminController::class, 'trajets');
$router->post('/admin/trajets/supprimer', AdminController::class, 'deleteTrajet');

$router->dispatch((string) $_SERVER['REQUEST_METHOD'], (string) $_SERVER['REQUEST_URI']);