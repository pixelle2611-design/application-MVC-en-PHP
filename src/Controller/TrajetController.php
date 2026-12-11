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
 * Gère la création des trajets par les utilisateurs connectés.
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

        $this->renderForm($user, [], []);
    }

    /**
     * Valide les données reçues puis enregistre le trajet.
     */
    public function store(): void
    {
        $user = $this->requireUser();

        $input = [
            'id_agence_depart'   => (string) ($_POST['id_agence_depart'] ?? ''),
            'id_agence_arrivee'  => (string) ($_POST['id_agence_arrivee'] ?? ''),
            'date_heure_depart'  => (string) ($_POST['date_heure_depart'] ?? ''),
            'date_heure_arrivee' => (string) ($_POST['date_heure_arrivee'] ?? ''),
            'places_total'       => (string) ($_POST['places_total'] ?? ''),
            'places_disponibles' => (string) ($_POST['places_disponibles'] ?? ''),
        ];

        $agenceIds = array_map(
            fn (array $agence): int => (int) $agence['id_agence'],
            (new Agence(Database::getConnection()))->findAll()
        );

        $errors = $this->validate($input, $agenceIds);

        if ($errors !== []) {
            $this->renderForm($user, $input, $errors);
            return;
        }

        $depart  = $this->parseDate($input['date_heure_depart']);
        $arrivee = $this->parseDate($input['date_heure_arrivee']);

        // Les dates sont forcément valides ici : validate() a déjà été passée
        if ($depart === null || $arrivee === null) {
            $this->renderForm($user, $input, $errors);
            return;
        }

        (new Trajet(Database::getConnection()))->create([
            'date_heure_depart'  => $depart->format('Y-m-d H:i:s'),
            'date_heure_arrivee' => $arrivee->format('Y-m-d H:i:s'),
            'places_total'       => (int) $input['places_total'],
            'places_disponibles' => (int) $input['places_disponibles'],
            'id_agence_depart'   => (int) $input['id_agence_depart'],
            'id_agence_arrivee'  => (int) $input['id_agence_arrivee'],
            'id_auteur'          => (int) $user['id_utilisateur'],
        ]);

        $_SESSION['flash'] = 'Le trajet a été créé.';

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
     * Affiche le formulaire avec les valeurs saisies et les erreurs éventuelles.
     *
     * @param array<string, mixed>  $user   Utilisateur connecté
     * @param array<string, string> $old    Valeurs déjà saisies
     * @param array<string, string> $errors Messages d'erreur par champ
     */
    private function renderForm(array $user, array $old, array $errors): void
    {
        $this->render('trajet/create', [
            'title'   => 'Créer un trajet',
            'user'    => $user,
            'agences' => (new Agence(Database::getConnection()))->findAll(),
            'old'     => $old,
            'errors'  => $errors,
        ]);
    }

    /**
     * Contrôle la cohérence des données saisies.
     *
     * @param array<string, string> $input     Valeurs saisies
     * @param array<int, int>       $agenceIds Identifiants d'agences existants
     *
     * @return array<string, string> Messages d'erreur indexés par champ
     */
    private function validate(array $input, array $agenceIds): array
    {
        $errors = [];

        $depart  = (int) $input['id_agence_depart'];
        $arrivee = (int) $input['id_agence_arrivee'];

        if (!in_array($depart, $agenceIds, true)) {
            $errors['id_agence_depart'] = "Choisissez une agence de départ.";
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
            $errors['date_heure_depart'] = "Le départ doit être dans le futur.";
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
            'options' => ['min_range' => 1, 'max_range' => is_int($total) ? $total : self::PLACES_MAX],
        ]);

        if ($disponibles === false) {
            $errors['places_disponibles'] = 'Les places disponibles doivent être comprises entre 1 et le nombre total de places.';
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