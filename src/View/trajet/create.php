<?php
/**
 * Formulaire de création ou de modification d'un trajet.
 *
 * @var string                           $title          Titre de la page
 * @var string                           $formAction     Adresse d'envoi du formulaire
 * @var string                           $submitLabel    Texte du bouton d'envoi
 * @var int                              $minDisponibles Minimum de places disponibles
 * @var array<string, mixed>             $user           Utilisateur connecté
 * @var array<int, array<string, mixed>> $agences        Liste des agences
 * @var array<string, string>            $old            Valeurs à afficher dans les champs
 * @var array<string, string>            $errors         Messages d'erreur par champ
 */

$escape  = fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$value   = fn (string $field): string => $escape($old[$field] ?? '');
$invalid = fn (string $field): string => isset($errors[$field]) ? ' is-invalid' : '';

/**
 * Affiche le message d'erreur d'un champ, s'il y en a un.
 */
$feedback = function (string $field) use ($errors, $escape): void {
    if (isset($errors[$field])) {
        echo '<div class="invalid-feedback">' . $escape($errors[$field]) . '</div>';
    }
};
?>
<h2 class="mb-4"><?= $escape($title) ?></h2>

<form action="<?= $escape($formAction) ?>" method="post" class="col-lg-8">

    <fieldset class="mb-4">
        <legend class="h5">Vos informations</legend>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" value="<?= $escape($user['nom']) ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" value="<?= $escape($user['prenom']) ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" value="<?= $escape($user['email']) ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="tel" class="form-control" id="telephone" value="<?= $escape($user['telephone']) ?>" readonly>
            </div>
        </div>
    </fieldset>

    <fieldset class="mb-4">
        <legend class="h5">Le trajet</legend>
        <div class="row g-3">

            <div class="col-md-6">
                <label for="id_agence_depart" class="form-label">Agence de départ</label>
                <select class="form-select<?= $invalid('id_agence_depart') ?>" id="id_agence_depart" name="id_agence_depart" required>
                    <option value="">Choisir…</option>
                    <?php foreach ($agences as $agence) : ?>
                        <option value="<?= (int) $agence['id_agence'] ?>"
                            <?= $value('id_agence_depart') === (string) $agence['id_agence'] ? 'selected' : '' ?>>
                            <?= $escape($agence['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php $feedback('id_agence_depart'); ?>
            </div>

            <div class="col-md-6">
                <label for="id_agence_arrivee" class="form-label">Agence d'arrivée</label>
                <select class="form-select<?= $invalid('id_agence_arrivee') ?>" id="id_agence_arrivee" name="id_agence_arrivee" required>
                    <option value="">Choisir…</option>
                    <?php foreach ($agences as $agence) : ?>
                        <option value="<?= (int) $agence['id_agence'] ?>"
                            <?= $value('id_agence_arrivee') === (string) $agence['id_agence'] ? 'selected' : '' ?>>
                            <?= $escape($agence['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php $feedback('id_agence_arrivee'); ?>
            </div>

            <div class="col-md-6">
                <label for="date_heure_depart" class="form-label">Date et heure de départ</label>
                <input type="datetime-local" class="form-control<?= $invalid('date_heure_depart') ?>"
                       id="date_heure_depart" name="date_heure_depart" value="<?= $value('date_heure_depart') ?>" required>
                <?php $feedback('date_heure_depart'); ?>
            </div>

            <div class="col-md-6">
                <label for="date_heure_arrivee" class="form-label">Date et heure d'arrivée</label>
                <input type="datetime-local" class="form-control<?= $invalid('date_heure_arrivee') ?>"
                       id="date_heure_arrivee" name="date_heure_arrivee" value="<?= $value('date_heure_arrivee') ?>" required>
                <?php $feedback('date_heure_arrivee'); ?>
            </div>

            <div class="col-md-6">
                <label for="places_total" class="form-label">Nombre total de places</label>
                <input type="number" class="form-control<?= $invalid('places_total') ?>"
                       id="places_total" name="places_total" min="1" max="9" value="<?= $value('places_total') ?>" required>
                <?php $feedback('places_total'); ?>
            </div>

            <div class="col-md-6">
                <label for="places_disponibles" class="form-label">Places disponibles</label>
                <input type="number" class="form-control<?= $invalid('places_disponibles') ?>"
                       id="places_disponibles" name="places_disponibles" min="<?= (int) $minDisponibles ?>" max="9"
                       value="<?= $value('places_disponibles') ?>" required>
                <?php $feedback('places_disponibles'); ?>
            </div>

        </div>
    </fieldset>

    <button type="submit" class="btn btn-primary"><?= $escape($submitLabel) ?></button>
    <a href="/" class="btn btn-secondary">Annuler</a>
</form>