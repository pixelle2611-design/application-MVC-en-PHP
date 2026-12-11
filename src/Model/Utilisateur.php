<?php

declare(strict_types=1);

namespace App\Model;

use PDO;

/**
 * Accès aux données des utilisateurs.
 */
class Utilisateur
{
    /**
     * @param PDO $pdo Connexion à la base de données
     */
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Cherche un utilisateur à partir de son adresse email.
     *
     * @param string $email Adresse email saisie
     *
     * @return array<string, mixed>|null Les données de l'utilisateur, ou null s'il n'existe pas
     */
    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM utilisateur WHERE email = :email');
        $statement->execute(['email' => $email]);

        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    /**
     * Cherche un utilisateur à partir de son identifiant.
     *
     * @param int $id Identifiant de l'utilisateur
     *
     * @return array<string, mixed>|null Les données de l'utilisateur, ou null s'il n'existe pas
     */
    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM utilisateur WHERE id_utilisateur = :id');
        $statement->execute(['id' => $id]);

        $user = $statement->fetch();

        return $user === false ? null : $user;
    }
}