<?php
/**
 * Gabarit commun à toutes les pages.
 *
 * @var string $content Contenu de la vue
 * @var string $title   Titre de la page
 */

// Utilisateur connecté (null si visiteur)
$currentUser = $_SESSION['user'] ?? null;
$isAdmin     = $currentUser !== null && $currentUser['role'] === 'admin';
$escape      = fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

// Message temporaire : lu une fois puis supprimé de la session
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title ?? 'Touche pas au klaxon') ?></title>
    <link rel="stylesheet" href="/css/main.css">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="d-flex flex-column min-vh-100">

    <header class="container mt-3">
        <nav class="navbar bg-light border border-2 border-dark rounded-4 px-3">
            <h1 class="h5 mb-0">
                <a class="navbar-brand" href="<?= $isAdmin ? '/admin' : '/' ?>">Touche pas au klaxon</a>
            </h1>

            <div class="d-flex align-items-center gap-2">
                <?php if ($currentUser === null) : ?>
                    <a class="btn btn-dark" href="/connexion">Connexion</a>
                <?php else : ?>
                    <?php if ($isAdmin) : ?>
                        <a class="btn btn-secondary" href="/admin/utilisateurs">Utilisateurs</a>
                        <a class="btn btn-secondary" href="/admin/agences">Agences</a>
                        <a class="btn btn-secondary" href="/admin/trajets">Trajets</a>
                    <?php else : ?>
                        <a class="btn btn-dark" href="/trajets/creer">Créer un trajet</a>
                    <?php endif; ?>

                    <span>Bonjour <?= $escape($currentUser['prenom']) ?> <?= $escape($currentUser['nom']) ?></span>
                    <a class="btn btn-dark" href="/deconnexion">Déconnexion</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main class="container flex-grow-1 mt-4">
         <?php if ($flash !== null) : ?>
            <div class="alert alert-secondary" role="alert"><?= $escape($flash) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <footer class="container text-center py-3">
        <span>© <?= date('Y') ?> - Touche pas au klaxon</span>
    </footer>

</body>
</html>