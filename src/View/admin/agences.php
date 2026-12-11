<?php
/**
 * Liste des agences, avec création, modification et suppression.
 *
 * @var array<int, array<string, mixed>> $agences
 */

$escape = fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Agences</h2>
    <a class="btn btn-primary" href="/admin/agences/creer">Créer une agence</a>
</div>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($agences as $agence) : ?>
                <tr>
                    <td><?= $escape($agence['nom']) ?></td>
                    <td class="text-end">
                        <a class="btn btn-link p-0" title="Modifier"
                           href="/admin/agences/modifier?id=<?= (int) $agence['id_agence'] ?>">&#9998;</a>
                        <form action="/admin/agences/supprimer" method="post" class="d-inline"
                              onsubmit="return confirm('Supprimer cette agence ?');">
                            <input type="hidden" name="id" value="<?= (int) $agence['id_agence'] ?>">
                            <button type="submit" class="btn btn-link p-0" title="Supprimer">&#128465;&#65039;</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>