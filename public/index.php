<?php

declare(strict_types=1);
use App\Controller\TrajetController;
use App\Controller\AuthController;
use App\Controller\HomeController;
use App\Core\Router;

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

$router->dispatch((string) $_SERVER['REQUEST_METHOD'], (string) $_SERVER['REQUEST_URI']);