<?php
/**
 * Liste de tous les trajets (vue administrateur), avec suppression.
 *
 * @var array<int, array<string, mixed>> $trajets
 */

$formatDate  = fn (string $value): string => (new DateTimeImmutable($value))->format('d/m/Y');
$formatHeure = fn (string $value): string => (new DateTimeImmutable($value))->format('H:i');
$escape      = fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<h2 class="mb-4">Trajets</h2>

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
                <th>Auteur</th>
                <th><span class="visually-hidden">Actions</span></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($trajets as $trajet) : ?>
                <tr>
                    <td><?= $escape($trajet['agence_depart']) ?></td>
                    <td><?= $formatDate($trajet['date_heure_depart']) ?></td>
                    <td><?= $formatHeure($trajet['date_heure_depart']) ?></td>
                    <td><?= $escape($trajet['agence_arrivee']) ?></td>
                    <td><?= $formatDate($trajet['date_heure_arrivee']) ?></td>
                    <td><?= $formatHeure($trajet['date_heure_arrivee']) ?></td>
                    <td><?= $escape($trajet['places_disponibles']) ?> / <?= $escape($trajet['places_total']) ?></td>
                    <td><?= $escape($trajet['auteur_prenom']) ?> <?= $escape($trajet['auteur_nom']) ?></td>
                    <td>
                        <form action="/admin/trajets/supprimer" method="post" class="d-inline"
                              onsubmit="return confirm('Supprimer ce trajet ?');">
                            <input type="hidden" name="id" value="<?= (int) $trajet['id_trajet'] ?>">
                            <button type="submit" class="btn btn-link p-0" title="Supprimer">&#128465;&#65039;</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>