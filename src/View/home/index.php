<?php
/**
 * Page d'accueil : liste des trajets disponibles.
 *
 * @var array<int, array<string, mixed>> $trajets
 */

$currentUser = $_SESSION['user'] ?? null;
$isLogged    = $currentUser !== null;

$formatDate  = fn (string $value): string => (new DateTimeImmutable($value))->format('d/m/Y');
$formatHeure = fn (string $value): string => (new DateTimeImmutable($value))->format('H:i');
$formatTel   = fn (string $value): string => implode(' ', str_split($value, 2));
$escape      = fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<h2 class="mb-4">
    <?= $isLogged ? 'Trajets proposés' : 'Pour obtenir plus d\'informations sur un trajet, veuillez vous connecter' ?>
</h2>

<div class="table-responsive">
    <table class="table table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>Départ</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Places</th>
                <?php if ($isLogged) : ?>
                    <th><span class="visually-hidden">Actions</span></th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($trajets as $trajet) : ?>
                <?php $isAuthor = $isLogged && $currentUser['id'] === (int) $trajet['id_auteur']; ?>
                <tr>
                    <td><?= $escape($trajet['agence_depart']) ?></td>
                    <td><?= $formatDate($trajet['date_heure_depart']) ?></td>
                    <td><?= $formatHeure($trajet['date_heure_depart']) ?></td>
                    <td><?= $escape($trajet['agence_arrivee']) ?></td>
                    <td><?= $formatDate($trajet['date_heure_arrivee']) ?></td>
                    <td><?= $formatHeure($trajet['date_heure_arrivee']) ?></td>
                    <td><?= $escape($trajet['places_disponibles']) ?></td>
                    <?php if ($isLogged) : ?>
                        <td>
                            <button type="button" class="btn btn-link p-0" title="Détails"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal-trajet-<?= (int) $trajet['id_trajet'] ?>">
                                &#128065;
                            </button>
  <?php if ($isAuthor) : ?>
         <a class="btn btn-link p-0" title="Modifier"
             href="/trajets/modifier?id=<?= (int) $trajet['id_trajet'] ?>">&#9998;</a>
    <form action="/trajets/supprimer" method="post" class="d-inline"
          onsubmit="return confirm('Supprimer ce trajet ?');">
        <input type="hidden" name="id" value="<?= (int) $trajet['id_trajet'] ?>">
        <button type="submit" class="btn btn-link p-0" title="Supprimer">&#128465;&#65039;</button>
    </form>
<?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($isLogged) : ?>
    <?php foreach ($trajets as $trajet) : ?>
        <div class="modal fade" id="modal-trajet-<?= (int) $trajet['id_trajet'] ?>" tabindex="-1"
             aria-labelledby="titre-trajet-<?= (int) $trajet['id_trajet'] ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title h5" id="titre-trajet-<?= (int) $trajet['id_trajet'] ?>">
                            <?= $escape($trajet['agence_depart']) ?> &rarr; <?= $escape($trajet['agence_arrivee']) ?>
                        </h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <dl class="mb-0">
                            <dt>Auteur</dt>
                            <dd><?= $escape($trajet['auteur_prenom']) ?> <?= $escape($trajet['auteur_nom']) ?></dd>
                            <dt>Téléphone</dt>
                            <dd><?= $escape($formatTel((string) $trajet['auteur_telephone'])) ?></dd>
                            <dt>Email</dt>
                            <dd><?= $escape($trajet['auteur_email']) ?></dd>
                            <dt>Nombre total de places</dt>
                            <dd><?= $escape($trajet['places_total']) ?></dd>
                        </dl>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>