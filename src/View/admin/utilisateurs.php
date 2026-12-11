<?php
/**
 * Liste des utilisateurs (lecture seule).
 *
 * @var array<int, array<string, mixed>> $utilisateurs
 */

$escape    = fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$formatTel = fn (string $value): string => implode(' ', str_split($value, 2));
?>
<h2 class="mb-4">Utilisateurs</h2>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Rôle</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $utilisateur) : ?>
                <tr>
                    <td><?= $escape($utilisateur['nom']) ?></td>
                    <td><?= $escape($utilisateur['prenom']) ?></td>
                    <td><?= $escape($formatTel((string) $utilisateur['telephone'])) ?></td>
                    <td><?= $escape($utilisateur['email']) ?></td>
                    <td><?= $utilisateur['role'] === 'admin' ? 'Administrateur' : 'Employé' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>