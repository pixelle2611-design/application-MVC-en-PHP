<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Database;
use App\Model\Utilisateur;

/**
 * Gère la connexion et la déconnexion des utilisateurs.
 */
class AuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function showLogin(): void
    {
        $this->render('auth/login', [
            'title' => 'Connexion',
            'error' => null,
        ]);
    }

    /**
     * Vérifie les identifiants saisis et ouvre la session.
     */
    public function login(): void
    {
        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $utilisateurModel = new Utilisateur(Database::getConnection());
        $user = $utilisateurModel->findByEmail($email);

        // Message volontairement identique que l'email ou le mot de passe soit faux
        if ($user === null || !password_verify($password, (string) $user['mot_de_passe'])) {
            $this->render('auth/login', [
                'title' => 'Connexion',
                'error' => 'Identifiants incorrects.',
            ]);
            return;
        }

        // Nouvel identifiant de session : protège contre le vol de session
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'     => (int) $user['id_utilisateur'],
            'nom'    => (string) $user['nom'],
            'prenom' => (string) $user['prenom'],
            'role'   => (string) $user['role'],
        ];

        header('Location: /');
        exit;
    }

    /**
     * Ferme la session et retourne à l'accueil.
     */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: /');
        exit;
    }
}