# Touche pas au klaxon

Application web de covoiturage entre les sites d'une entreprise. Les employés proposent leurs trajets, les autres peuvent les consulter et contacter l'auteur. Projet réalisé dans le cadre de ma formation de développeuse web au Centre Européen de Formation.

Dépôt GitHub : https://github.com/pixelle2611-design/application-MVC-en-PHP

## Ce que fait l'application

**Visiteur (non connecté)**
- Voit la liste des trajets à venir qui ont encore des places, triés par date de départ.

**Employé connecté**
- Voit les détails d'un trajet (auteur, téléphone, email, nombre total de places) dans une fenêtre modale.
- Crée un trajet, avec des contrôles de cohérence (agences différentes, arrivée après le départ, nombre de places valide).
- Modifie et supprime ses propres trajets uniquement.

**Administrateur**
- Consulte la liste des utilisateurs.
- Crée, modifie et supprime des agences (une agence utilisée par un trajet ne peut pas être supprimée).
- Consulte tous les trajets et peut les supprimer.

## Technologies

- PHP 8.3, architecture MVC faite maison (routeur, contrôleurs, modèles, vues)
- MySQL / MariaDB avec PDO (requêtes préparées)
- Bootstrap 5 et Sass (palette imposée, via les variables Bootstrap)
- PHPUnit pour les tests, PHPStan (niveau 6) pour l'analyse statique
- Code documenté avec DocBlock

## Installation

### Prérequis

- PHP 8.1 ou plus, Composer, Node.js et npm
- MySQL 8.0.16 ou plus (ou MariaDB 10.2.1 ou plus), car j'utilise des contraintes `CHECK`

J'ai développé le projet avec Laragon sur Windows.

### Étapes

1. Récupérer le projet :
   ```
   git clone https://github.com/pixelle2611-design/application-MVC-en-PHP.git
   cd application-MVC-en-PHP
   ```

2. Installer les dépendances :
   ```
   composer install
   npm install
   ```

3. Compiler le CSS :
   ```
   npm run sass
   ```

4. Configurer la base de données dans `config/database.php` (hôte, port, utilisateur, mot de passe). Par défaut : `127.0.0.1`, port `3307`, utilisateur `root`, sans mot de passe. Le port 3307 est celui de mon MySQL Laragon, il faut mettre `3306` si c'est le port habituel chez toi.

5. Créer la base et la remplir avec le jeu d'essais (adapter le port avec `-P`, et ajouter `-p` si `root` a un mot de passe) :
   ```
   mysql -u root -h 127.0.0.1 -P 3307 -e "source sql/creation.sql"
   mysql -u root -h 127.0.0.1 -P 3307 -e "source sql/alimentation.sql"
   ```
   Attention : `creation.sql` supprime et recrée la base `touche_pas_au_klaxon`.

6. Lancer le serveur :
   ```
   php -S localhost:4000 -t public
   ```
   Puis ouvrir http://localhost:4000

## Comptes de test

Tous les comptes ont le même mot de passe : `Klaxon2024`

| Rôle | Email |
|---|---|
| Administrateur | admin@klaxon.fr |
| Employé | alexandre.martin@email.fr |

Les 20 employés du fichier RH sont dans la base, avec ce mot de passe.

## Utilisation

- Sur l'accueil, cliquer sur **Connexion** pour se connecter.
- Un employé a un bouton **Créer un trajet** dans le menu. Dans le tableau, l'œil affiche les détails, le crayon modifie et la corbeille supprime (sur ses propres trajets).
- L'administrateur a un menu **Utilisateurs / Agences / Trajets**. Le nom de l'application mène au tableau de bord.

## Tests et qualité du code

Les tests PHPUnit couvrent les écritures en base (création, modification, suppression des trajets et des agences, et règles de cohérence). Chaque test est annulé à la fin, donc la base n'est pas modifiée. Il faut que la base soit créée avant de les lancer.

```
vendor\bin\phpunit
vendor\bin\phpstan analyse
```

## Structure du projet

```
config/        configuration de la base de données
public/        point d'entrée (index.php) et CSS compilé
scss/          styles Sass
sql/           scripts de création et d'alimentation de la base
src/Controller contrôleurs
src/Core       routeur, connexion PDO, contrôleur de base
src/Model      modèles (accès à la base)
src/View       vues et gabarit commun
tests/         tests PHPUnit
```

## Remarques

- Les dates des trajets du jeu d'essais sont calculées à partir du jour où on lance `alimentation.sql`. Si les trajets disparaissent de l'accueil parce qu'ils sont dans le passé, il suffit de relancer les deux scripts SQL.
- Les mots de passe sont stockés hachés (`password_hash`).