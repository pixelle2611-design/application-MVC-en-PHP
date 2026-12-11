<?php

declare(strict_types=1);

namespace App\Model;

use PDO;

/**
 * Accès aux données des agences.
 */
class Agence
{
    /**
     * @param PDO $pdo Connexion à la base de données
     */
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Retourne toutes les agences, classées par nom.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $statement = $this->pdo->query('SELECT id_agence, nom FROM agence ORDER BY nom ASC');

        if ($statement === false) {
            return [];
        }

        return $statement->fetchAll();
    }

    /**
     * Cherche une agence à partir de son identifiant.
     *
     * @param int $id Identifiant de l'agence
     *
     * @return array<string, mixed>|null Les données de l'agence, ou null si elle n'existe pas
     */
    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT id_agence, nom FROM agence WHERE id_agence = :id');
        $statement->execute(['id' => $id]);

        $agence = $statement->fetch();

        return $agence === false ? null : $agence;
    }

    /**
     * Enregistre une nouvelle agence.
     *
     * @param string $nom Nom de l'agence (ville)
     *
     * @return int Identifiant de l'agence créée
     */
    public function create(string $nom): int
    {
        $statement = $this->pdo->prepare('INSERT INTO agence (nom) VALUES (:nom)');
        $statement->execute(['nom' => $nom]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Renomme une agence.
     *
     * @param int    $id  Identifiant de l'agence
     * @param string $nom Nouveau nom
     *
     * @return bool True si l'agence a été modifiée
     */
    public function update(int $id, string $nom): bool
    {
        $statement = $this->pdo->prepare('UPDATE agence SET nom = :nom WHERE id_agence = :id');
        $statement->execute(['nom' => $nom, 'id' => $id]);

        return $statement->rowCount() > 0;
    }

    /**
     * Supprime une agence.
     *
     * @param int $id Identifiant de l'agence
     *
     * @return bool True si l'agence a été supprimée
     */
    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM agence WHERE id_agence = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    /**
     * Indique si un nom d'agence est déjà pris.
     *
     * @param string $nom       Nom à tester
     * @param int    $excludeId Identifiant d'agence à ignorer (0 pour aucune)
     */
    public function existsByName(string $nom, int $excludeId = 0): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM agence WHERE nom = :nom AND id_agence <> :id'
        );
        $statement->execute(['nom' => $nom, 'id' => $excludeId]);

        return (int) $statement->fetchColumn() > 0;
    }

    /**
     * Indique si l'agence est utilisée par au moins un trajet.
     *
     * @param int $id Identifiant de l'agence
     */
    public function isUsed(int $id): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM trajet
             WHERE id_agence_depart = :depart OR id_agence_arrivee = :arrivee'
        );
        $statement->execute(['depart' => $id, 'arrivee' => $id]);

        return (int) $statement->fetchColumn() > 0;
    }
}