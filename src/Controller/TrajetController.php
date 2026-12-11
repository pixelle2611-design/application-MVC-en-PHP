<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Database;
use App\Model\Agence;
use App\Model\Trajet;
use App\Model\Utilisateur;
use DateTimeImmutable;

/**
 * Gère la création, la modification et la suppression des trajets.
 */
class TrajetController extends Controller
{
    /** Format envoyé par les champs datetime-local du formulaire. */
    private const DATE_FORMAT = 'Y-m-d\TH:i';

    /** Nombre maximum de places proposé pour un trajet. */
    private const PLACES_MAX = 9;

    /**
     * Affiche le formulaire de création d'un trajet.
     */
    public function showCreate(): void
    {
        $user = $this->requireUser();

        $this->renderForm($user, [], [], null);
    }

    /**
     * Valide les données reçues puis enregistre le nouveau trajet.
     */
    public function store(): void
    {
        $user  = $this->requireUser();
        $input = $this->collectInput();

        $errors = $this->validate($input, 1);
        $data   = $errors === [] ? $this->buildData($input) : null;

        if ($data === null) {
            $this->renderForm($user, $input, $errors, null);
            return;
        }

        (new Trajet(Database::getConnection()))->create(
            $data + ['id_auteur' => (int) $user['id_utilisateur']]
        );

        $_SESSION['flash'] = 'Le trajet a été créé.';

        header('Location: /');
        exit;
    }

    /**
     * Affiche le formulaire de modification (réservé à l'auteur).
     */
    public function showEdit(): void
    {
        $user   = $this->requireUser();
        $trajet = $this->loadOwnTrajet($user, (int) ($_GET['id'] ?? 0));

        $this->renderForm($user, $this->toFormValues($trajet), [], $trajet);
    }

    /**
     * Valide les données reçues puis met à jour le trajet (réservé à l'auteur).
     */
    public function update(): void
    {
        $user   = $this->requireUser();
        $trajet = $this->loadOwnTrajet($user, (int) ($_GET['id'] ?? 0));
        $input  = $this->collectInput();

        $errors = $this->validate($input, 0);
        $data   = $errors === [] ? $this->buildData($input) : null;

        if ($data === null) {
            $this->renderForm($user, $input, $errors, $trajet);
            return;
        }

        (new Trajet(Database::getConnection()))->update((int) $trajet['id_trajet'], $data);

        $_SESSION['flash'] = 'Le trajet a été modifié.';

        header('Location: /');
        exit;
    }

    /**
     * Supprime un trajet (réservé à son auteur ou à l'administrateur).
     */
    public function delete(): void
    {
        $user   = $this->requireUser();
        $trajet = $this->loadTrajet((int) ($_POST['id'] ?? 0));

        $isAuthor = (int) $trajet['id_auteur'] === (int) $user['id_utilisateur'];
        $isAdmin  = $user['role'] === 'admin';

        if (!$isAuthor && !$isAdmin) {
            $this->deny();
        }

        (new Trajet(Database::getConnection()))->delete((int) $trajet['id_trajet']);

        $_SESSION['flash'] = 'Le trajet a été supprimé.';

        header('Location: /');
        exit;
    }

    /**
     * Retourne l'utilisateur connecté, ou redirige vers la connexion.
     *
     * @return array<string, mixed>
     */
    private function requireUser(): array
    {
        $sessionUser = $_SESSION['user'] ?? null;

        if (!is_array($sessionUser)) {
            header('Location: /connexion');
            exit;
        }

        $user = (new Utilisateur(Database::getConnection()))->findById((int) $sessionUser['id']);

        if ($user === null) {
            header('Location: /connexion');
            exit;
        }

        return $user;
    }

    /**
     * Charge un trajet, ou répond 404 s'il n'existe pas.
     *
     * @param int $id Identifiant du trajet
     *
     * @return array<string, mixed>
     */
    private function loadTrajet(int $id): array
    {
        $trajet = (new Trajet(Database::getConnection()))->findById($id);

        if ($trajet === null) {
            http_response_code(404);
            echo 'Trajet introuvable';
            exit;
        }

        return $trajet;
    }

    /**
     * Charge un trajet et vérifie que l'utilisateur en est l'auteur.
     *
     * @param array<string, mixed> $user Utilisateur connecté
     * @param int                  $id   Identifiant du trajet
     *
     * @return array<string, mixed>
     */
    private function loadOwnTrajet(array $user, int $id): array
    {
        $trajet = $this->loadTrajet($id);

        if ((int) $trajet['id_auteur'] !== (int) $user['id_utilisateur']) {
            $this->deny();
        }

        return $trajet;
    }

    /**
     * Répond 403 et arrête le script.
     */
    private function deny(): never
    {
        http_response_code(403);
        echo 'Accès refusé';
        exit;
    }

    /**
     * Lit les champs du formulaire.
     *
     * @return array<string, string>
     */
    private function collectInput(): array
    {
        return [
            'id_agence_depart'   => (string) ($_POST['id_agence_depart'] ?? ''),
            'id_agence_arrivee'  => (string) ($_POST['id_agence_arrivee'] ?? ''),
            'date_heure_depart'  => (string) ($_POST['date_heure_depart'] ?? ''),
            'date_heure_arrivee' => (string) ($_POST['date_heure_arrivee'] ?? ''),
            'places_total'       => (string) ($_POST['places_total'] ?? ''),
            'places_disponibles' => (string) ($_POST['places_disponibles'] ?? ''),
        ];
    }

    /**
     * Convertit les données validées en valeurs prêtes pour la base.
     *
     * @param array<string, string> $input Valeurs saisies et déjà validées
     *
     * @return array{
     *     date_heure_depart: string,
     *     date_heure_arrivee: string,
     *     places_total: int,
     *     places_disponibles: int,
     *     id_agence_depart: int,
     *     id_agence_arrivee: int
     * }|null Null si une date est illisible
     */
    private function buildData(array $input): ?array
    {
        $depart  = $this->parseDate($input['date_heure_depart']);
        $arrivee = $this->parseDate($input['date_heure_arrivee']);

        if ($depart === null || $arrivee === null) {
            return null;
        }

        return [
            'date_heure_depart'  => $depart->format('Y-m-d H:i:s'),
            'date_heure_arrivee' => $arrivee->format('Y-m-d H:i:s'),
            'places_total'       => (int) $input['places_total'],
            'places_disponibles' => (int) $input['places_disponibles'],
            'id_agence_depart'   => (int) $input['id_agence_depart'],
            'id_agence_arrivee'  => (int) $input['id_agence_arrivee'],
        ];
    }

    /**
     * Transforme un trajet de la base en valeurs pour le formulaire.
     *
     * @param array<string, mixed> $trajet Trajet issu de la base
     *
     * @return array<string, string>
     */
    private function toFormValues(array $trajet): array
    {
        return [
            'id_agence_depart'   => (string) $trajet['id_agence_depart'],
            'id_agence_arrivee'  => (string) $trajet['id_agence_arrivee'],
            'date_heure_depart'  => (new DateTimeImmutable((string) $trajet['date_heure_depart']))->format(self::DATE_FORMAT),
            'date_heure_arrivee' => (new DateTimeImmutable((string) $trajet['date_heure_arrivee']))->format(self::DATE_FORMAT),
            'places_total'       => (string) $trajet['places_total'],
            'places_disponibles' => (string) $trajet['places_disponibles'],
        ];
    }

    /**
     * Affiche le formulaire avec les valeurs saisies et les erreurs éventuelles.
     *
     * @param array<string, mixed>      $user   Utilisateur connecté
     * @param array<string, string>     $old    Valeurs à afficher dans les champs
     * @param array<string, string>     $errors Messages d'erreur par champ
     * @param array<string, mixed>|null $trajet Trajet modifié, ou null en création
     */
    private function renderForm(array $user, array $old, array $errors, ?array $trajet): void
    {
        $isEdit = $trajet !== null;

        $this->render('trajet/create', [
            'title'          => $isEdit ? 'Modifier un trajet' : 'Créer un trajet',
            'formAction'     => $isEdit ? '/trajets/modifier?id=' . (int) $trajet['id_trajet'] : '/trajets/creer',
            'submitLabel'    => $isEdit ? 'Enregistrer' : 'Créer le trajet',
            'minDisponibles' => $isEdit ? 0 : 1,
            'user'           => $user,
            'agences'        => (new Agence(Database::getConnection()))->findAll(),
            'old'            => $old,
            'errors'         => $errors,
        ]);
    }

    /**
     * Contrôle la cohérence des données saisies.
     *
     * @param array<string, string> $input          Valeurs saisies
     * @param int                   $minDisponibles Minimum autorisé pour les places disponibles
     *
     * @return array<string, string> Messages d'erreur indexés par champ
     */
    private function validate(array $input, int $minDisponibles): array
    {
        $errors = [];

        $agenceIds = array_map(
            fn (array $agence): int => (int) $agence['id_agence'],
            (new Agence(Database::getConnection()))->findAll()
        );

        $depart  = (int) $input['id_agence_depart'];
        $arrivee = (int) $input['id_agence_arrivee'];

        if (!in_array($depart, $agenceIds, true)) {
            $errors['id_agence_depart'] = 'Choisissez une agence de départ.';
        }

        if (!in_array($arrivee, $agenceIds, true)) {
            $errors['id_agence_arrivee'] = "Choisissez une agence d'arrivée.";
        }

        if ($errors === [] && $depart === $arrivee) {
            $errors['id_agence_arrivee'] = "Les agences de départ et d'arrivée doivent être différentes.";
        }

        $dateDepart  = $this->parseDate($input['date_heure_depart']);
        $dateArrivee = $this->parseDate($input['date_heure_arrivee']);

        if ($dateDepart === null) {
            $errors['date_heure_depart'] = "La date et l'heure de départ sont invalides.";
        } elseif ($dateDepart <= new DateTimeImmutable()) {
            $errors['date_heure_depart'] = 'Le départ doit être dans le futur.';
        }

        if ($dateArrivee === null) {
            $errors['date_heure_arrivee'] = "La date et l'heure d'arrivée sont invalides.";
        } elseif ($dateDepart !== null && $dateArrivee <= $dateDepart) {
            $errors['date_heure_arrivee'] = "L'arrivée doit être après le départ.";
        }

        $total = filter_var($input['places_total'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => self::PLACES_MAX],
        ]);

        if ($total === false) {
            $errors['places_total'] = 'Le nombre total de places doit être compris entre 1 et ' . self::PLACES_MAX . '.';
        }

        $disponibles = filter_var($input['places_disponibles'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => $minDisponibles, 'max_range' => is_int($total) ? $total : self::PLACES_MAX],
        ]);

        if ($disponibles === false) {
            $errors['places_disponibles'] = 'Les places disponibles doivent être comprises entre '
                . $minDisponibles . ' et le nombre total de places.';
        }

        return $errors;
    }

    /**
     * Convertit une saisie datetime-local en date, ou null si elle est invalide.
     *
     * @param string $value Valeur saisie (ex : 2026-12-12T08:00)
     */
    private function parseDate(string $value): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat(self::DATE_FORMAT, $value);

        return $date === false ? null : $date;
    }
}