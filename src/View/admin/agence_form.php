<?php
/**
 * Formulaire de création ou de modification d'une agence.
 *
 * @var string      $title       Titre de la page
 * @var string      $formAction  Adresse d'envoi du formulaire
 * @var string      $submitLabel Texte du bouton d'envoi
 * @var string      $nom         Nom à afficher dans le champ
 * @var string|null $error       Message d'erreur éventuel
 */

$escape = fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<h2 class="mb-4"><?= $escape($title) ?></h2>

<form action="<?= $escape($formAction) ?>" method="post" class="col-md-6">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom de l'agence</label>
        <input type="text" class="form-control<?= $error !== null ? ' is-invalid' : '' ?>"
               id="nom" name="nom" maxlength="100" value="<?= $escape($nom) ?>" required>
        <?php if ($error !== null) : ?>
            <div class="invalid-feedback"><?= $escape($error) ?></div>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary"><?= $escape($submitLabel) ?></button>
    <a href="/admin/agences" class="btn btn-secondary">Annuler</a>
</form>