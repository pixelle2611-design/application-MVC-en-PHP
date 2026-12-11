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
     * Retourne tous les utilisateurs, classés par nom puis prénom.
     * Le mot de passe n'est volontairement pas sélectionné.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $statement = $this->pdo->query(
            'SELECT id_utilisateur, nom, prenom, telephone, email, role
             FROM utilisateur
             ORDER BY nom ASC, prenom ASC'
        );

        if ($statement === false) {
            return [];
        }

        return $statement->fetchAll();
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