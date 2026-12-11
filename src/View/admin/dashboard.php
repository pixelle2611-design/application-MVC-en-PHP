<?php
/**
 * Tableau de bord de l'administrateur.
 *
 * @var int $nbUtilisateurs Nombre d'utilisateurs
 * @var int $nbAgences      Nombre d'agences
 * @var int $nbTrajets      Nombre de trajets
 */
?>
<h2 class="mb-4">Tableau de bord</h2>

<div class="row g-4">
    <div class="col-md-4">
        <article class="card h-100">
            <div class="card-body">
                <h3 class="card-title h5">Utilisateurs</h3>
                <p class="display-6"><?= (int) $nbUtilisateurs ?></p>
                <a class="btn btn-primary" href="/admin/utilisateurs">Voir la liste</a>
            </div>
        </article>
    </div>

    <div class="col-md-4">
        <article class="card h-100">
            <div class="card-body">
                <h3 class="card-title h5">Agences</h3>
                <p class="display-6"><?= (int) $nbAgences ?></p>
                <a class="btn btn-primary" href="/admin/agences">Gérer les agences</a>
            </div>
        </article>
    </div>

    <div class="col-md-4">
        <article class="card h-100">
            <div class="card-body">
                <h3 class="card-title h5">Trajets</h3>
                <p class="display-6"><?= (int) $nbTrajets ?></p>
                <a class="btn btn-primary" href="/admin/trajets">Gérer les trajets</a>
            </div>
        </article>
    </div>
</div>