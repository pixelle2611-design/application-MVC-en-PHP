<?php
/**
 * Formulaire de connexion.
 *
 * @var string|null $error Message d'erreur à afficher, ou null
 */
?>
<h2 class="mb-4">Connexion</h2>

<?php if ($error !== null) : ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form action="/connexion" method="post" class="col-md-6">
    <div class="mb-3">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <button type="submit" class="btn btn-primary">Se connecter</button>
</form>