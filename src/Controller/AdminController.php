<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Database;
use App\Model\Agence;
use App\Model\Trajet;
use App\Model\Utilisateur;

/**
 * Gère le tableau de bord de l'administrateur.
 */
class AdminController extends Controller
{
    /** Longueur maximale du nom d'une agence (colonne VARCHAR(100)). */
    private const NOM_MAX = 100;

    /**
     * Affiche le tableau de bord.
     */
    public function dashboard(): void
    {
        $this->requireAdmin();
        $pdo = Database::getConnection();

        $this->render('admin/dashboard', [
            'title'          => 'Tableau de bord',
            'nbUtilisateurs' => count((new Utilisateur($pdo))->findAll()),
            'nbAgences'      => count((new Agence($pdo))->findAll()),
            'nbTrajets'      => count((new Trajet($pdo))->findAll()),
        ]);
    }

    /**
     * Affiche la liste des utilisateurs.
     */
    public function users(): void
    {
        $this->requireAdmin();

        $this->render('admin/utilisateurs', [
            'title'        => 'Utilisateurs',
            'utilisateurs' => (new Utilisateur(Database::getConnection()))->findAll(),
        ]);
    }

    /**
     * Affiche la liste des agences.
     */
    public function agences(): void
    {
        $this->requireAdmin();

        $this->render('admin/agences', [
            'title'   => 'Agences',
            'agences' => (new Agence(Database::getConnection()))->findAll(),
        ]);
    }

    /**
     * Affiche le formulaire de création d'une agence.
     */
    public function showAgenceCreate(): void
    {
        $this->requireAdmin();

        $this->renderAgenceForm(null, '', null);
    }

    /**
     * Valide puis enregistre une nouvelle agence.
     */
    public function storeAgence(): void
    {
        $this->requireAdmin();

        $nom   = trim((string) ($_POST['nom'] ?? ''));
        $error = $this->validateAgenceName($nom, 0);

        if ($error !== null) {
            $this->renderAgenceForm(null, $nom, $error);
            return;
        }

        (new Agence(Database::getConnection()))->create($nom);

        $this->redirectWithFlash('/admin/agences', "L'agence a été créée.");
    }

    /**
     * Affiche le formulaire de modification d'une agence.
     */
    public function showAgenceEdit(): void
    {
        $this->requireAdmin();
        $agence = $this->loadAgence((int) ($_GET['id'] ?? 0));

        $this->renderAgenceForm($agence, (string) $agence['nom'], null);
    }

    /**
     * Valide puis enregistre le nouveau nom d'une agence.
     */
    public function updateAgence(): void
    {
        $this->requireAdmin();
        $agence = $this->loadAgence((int) ($_GET['id'] ?? 0));

        $nom   = trim((string) ($_POST['nom'] ?? ''));
        $error = $this->validateAgenceName($nom, (int) $agence['id_agence']);

        if ($error !== null) {
            $this->renderAgenceForm($agence, $nom, $error);
            return;
        }

        (new Agence(Database::getConnection()))->update((int) $agence['id_agence'], $nom);

        $this->redirectWithFlash('/admin/agences', "L'agence a été modifiée.");
    }

    /**
     * Supprime une agence, sauf si un trajet l'utilise.
     */
    public function deleteAgence(): void
    {
        $this->requireAdmin();
        $agence = $this->loadAgence((int) ($_POST['id'] ?? 0));

        $agenceModel = new Agence(Database::getConnection());

        if ($agenceModel->isUsed((int) $agence['id_agence'])) {
            $this->redirectWithFlash('/admin/agences', 'Suppression impossible : cette agence est utilisée par des trajets.');
        }

        $agenceModel->delete((int) $agence['id_agence']);

        $this->redirectWithFlash('/admin/agences', "L'agence a été supprimée.");
    }

    /**
     * Affiche la liste de tous les trajets.
     */
    public function trajets(): void
    {
        $this->requireAdmin();

        $this->render('admin/trajets', [
            'title'   => 'Trajets',
            'trajets' => (new Trajet(Database::getConnection()))->findAll(),
        ]);
    }

    /**
     * Supprime un trajet, quel que soit son auteur.
     */
    public function deleteTrajet(): void
    {
        $this->requireAdmin();

        $trajetModel = new Trajet(Database::getConnection());
        $trajet      = $trajetModel->findById((int) ($_POST['id'] ?? 0));

        if ($trajet === null) {
            $this->notFound('Trajet introuvable');
        }

        $trajetModel->delete((int) $trajet['id_trajet']);

        $this->redirectWithFlash('/admin/trajets', 'Le trajet a été supprimé.');
    }

    /**
     * Retourne l'administrateur connecté, ou bloque l'accès.
     *
     * @return array<string, mixed>
     */
    private function requireAdmin(): array
    {
        $sessionUser = $_SESSION['user'] ?? null;

        if (!is_array($sessionUser)) {
            header('Location: /connexion');
            exit;
        }

        // Le rôle est relu en base : on ne se fie pas uniquement à la session
        $user = (new Utilisateur(Database::getConnection()))->findById((int) $sessionUser['id']);

        if ($user === null) {
            header('Location: /connexion');
            exit;
        }

        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo 'Accès refusé';
            exit;
        }

        return $user;
    }

    /**
     * Charge une agence, ou répond 404 si elle n'existe pas.
     *
     * @param int $id Identifiant de l'agence
     *
     * @return array<string, mixed>
     */
    private function loadAgence(int $id): array
    {
        $agence = (new Agence(Database::getConnection()))->findById($id);

        if ($agence === null) {
            $this->notFound('Agence introuvable');
        }

        return $agence;
    }

    /**
     * Répond 404 avec un message et arrête le script.
     *
     * @param string $message Message affiché
     */
    private function notFound(string $message): never
    {
        http_response_code(404);
        echo $message;
        exit;
    }

    /**
     * Mémorise un message flash puis redirige.
     *
     * @param string $url     Adresse de redirection
     * @param string $message Message à afficher sur la page suivante
     */
    private function redirectWithFlash(string $url, string $message): never
    {
        $_SESSION['flash'] = $message;

        header('Location: ' . $url);
        exit;
    }

    /**
     * Affiche le formulaire d'une agence (création ou modification).
     *
     * @param array<string, mixed>|null $agence Agence modifiée, ou null en création
     * @param string                    $nom    Nom à afficher dans le champ
     * @param string|null               $error  Message d'erreur éventuel
     */
    private function renderAgenceForm(?array $agence, string $nom, ?string $error): void
    {
        $isEdit = $agence !== null;

        $this->render('admin/agence_form', [
            'title'       => $isEdit ? 'Modifier une agence' : 'Créer une agence',
            'formAction'  => $isEdit ? '/admin/agences/modifier?id=' . (int) $agence['id_agence'] : '/admin/agences/creer',
            'submitLabel' => $isEdit ? 'Enregistrer' : "Créer l'agence",
            'nom'         => $nom,
            'error'       => $error,
        ]);
    }

    /**
     * Contrôle le nom saisi pour une agence.
     *
     * @param string $nom       Nom saisi, sans espaces superflus
     * @param int    $excludeId Identifiant d'agence à ignorer pour l'unicité (0 en création)
     *
     * @return string|null Message d'erreur, ou null si le nom est valide
     */
    private function validateAgenceName(string $nom, int $excludeId): ?string
    {
        if ($nom === '') {
            return "Le nom de l'agence est obligatoire.";
        }

        if (mb_strlen($nom) > self::NOM_MAX) {
            return 'Le nom ne doit pas dépasser ' . self::NOM_MAX . ' caractères.';
        }

        if ((new Agence(Database::getConnection()))->existsByName($nom, $excludeId)) {
            return 'Cette agence existe déjà.';
        }

        return null;
    }
}