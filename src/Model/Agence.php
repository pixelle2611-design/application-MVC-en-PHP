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
}