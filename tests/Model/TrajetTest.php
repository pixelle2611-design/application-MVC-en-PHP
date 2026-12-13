<?php

declare(strict_types=1);

namespace App\Tests\Model;

use App\Core\Database;
use App\Model\Agence;
use App\Model\Trajet;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;

/**
 * Tests des écritures du modèle Trajet.
 * Chaque test s'exécute dans une transaction annulée à la fin :
 * la base n'est donc jamais modifiée.
 */
class TrajetTest extends TestCase
{
    private PDO $pdo;
    private Agence $agenceModel;
    private Trajet $trajetModel;
    private int $agenceDepart;
    private int $agenceArrivee;
    private int $auteur;

    protected function setUp(): void
    {
        $this->pdo = Database::getConnection();
        $this->pdo->beginTransaction();

        $this->agenceModel   = new Agence($this->pdo);
        $this->trajetModel   = new Trajet($this->pdo);
        $this->agenceDepart  = $this->agenceModel->create('Ville test depart');
        $this->agenceArrivee = $this->agenceModel->create('Ville test arrivee');

        $this->pdo->exec(
            "INSERT INTO utilisateur (nom, prenom, telephone, email, mot_de_passe)
             VALUES ('Test', 'Unit', '0600000001', 'phpunit@example.test', 'hash')"
        );
        $this->auteur = (int) $this->pdo->lastInsertId();
    }

    protected function tearDown(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    /**
     * Données valides d'un trajet, modifiables par chaque test.
     *
     * @param array<string, int|string> $overrides Valeurs à remplacer
     *
     * @return array{
     *     date_heure_depart: string,
     *     date_heure_arrivee: string,
     *     places_total: int,
     *     places_disponibles: int,
     *     id_agence_depart: int,
     *     id_agence_arrivee: int,
     *     id_auteur: int
     * }
     */
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'date_heure_depart'  => '2030-01-10 08:00:00',
            'date_heure_arrivee' => '2030-01-10 12:00:00',
            'places_total'       => 4,
            'places_disponibles' => 3,
            'id_agence_depart'   => $this->agenceDepart,
            'id_agence_arrivee'  => $this->agenceArrivee,
            'id_auteur'          => $this->auteur,
        ], $overrides);
    }

    public function testCreateInsertsTrajet(): void
    {
        $id = $this->trajetModel->create($this->validData());

        $trajet = $this->trajetModel->findById($id);

        $this->assertGreaterThan(0, $id);
        $this->assertNotNull($trajet);
        $this->assertSame($this->auteur, (int) $trajet['id_auteur']);
        $this->assertSame(4, (int) $trajet['places_total']);
        $this->assertSame(3, (int) $trajet['places_disponibles']);
    }

    public function testCreateRejectsSameAgencies(): void
    {
        $this->expectException(PDOException::class);

        $this->trajetModel->create($this->validData(['id_agence_arrivee' => $this->agenceDepart]));
    }

    public function testCreateRejectsArrivalBeforeDeparture(): void
    {
        $this->expectException(PDOException::class);

        $this->trajetModel->create($this->validData(['date_heure_arrivee' => '2030-01-10 07:00:00']));
    }

    public function testCreateRejectsTooManyAvailablePlaces(): void
    {
        $this->expectException(PDOException::class);

        $this->trajetModel->create($this->validData(['places_total' => 3, 'places_disponibles' => 5]));
    }

    public function testUpdateChangesTrajet(): void
    {
        $id = $this->trajetModel->create($this->validData());

        $updated = $this->trajetModel->update($id, [
            'date_heure_depart'  => '2030-02-01 09:00:00',
            'date_heure_arrivee' => '2030-02-01 13:00:00',
            'places_total'       => 5,
            'places_disponibles' => 2,
            'id_agence_depart'   => $this->agenceDepart,
            'id_agence_arrivee'  => $this->agenceArrivee,
        ]);

        $trajet = $this->trajetModel->findById($id);

        $this->assertTrue($updated);
        $this->assertNotNull($trajet);
        $this->assertSame(5, (int) $trajet['places_total']);
        $this->assertSame(2, (int) $trajet['places_disponibles']);
        // L'auteur ne change jamais lors d'une modification
        $this->assertSame($this->auteur, (int) $trajet['id_auteur']);
    }

    public function testDeleteRemovesTrajet(): void
    {
        $id = $this->trajetModel->create($this->validData());

        $deleted = $this->trajetModel->delete($id);

        $this->assertTrue($deleted);
        $this->assertNull($this->trajetModel->findById($id));
    }

    public function testDeleteUnknownTrajetReturnsFalse(): void
    {
        $this->assertFalse($this->trajetModel->delete(0));
    }

    public function testAgenceIsUsedOnceATrajetExists(): void
    {
        $this->assertFalse($this->agenceModel->isUsed($this->agenceDepart));

        $this->trajetModel->create($this->validData());

        $this->assertTrue($this->agenceModel->isUsed($this->agenceDepart));
        $this->assertTrue($this->agenceModel->isUsed($this->agenceArrivee));
    }
}