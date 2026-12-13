<?php

declare(strict_types=1);

namespace App\Tests\Model;

use App\Core\Database;
use App\Model\Agence;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;

/**
 * Tests des écritures du modèle Agence.
 * Chaque test s'exécute dans une transaction annulée à la fin :
 * la base n'est donc jamais modifiée.
 */
class AgenceTest extends TestCase
{
    private PDO $pdo;
    private Agence $agenceModel;

    protected function setUp(): void
    {
        $this->pdo = Database::getConnection();
        $this->pdo->beginTransaction();

        $this->agenceModel = new Agence($this->pdo);
    }

    protected function tearDown(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    public function testCreateAddsAgence(): void
    {
        $id = $this->agenceModel->create('Ville test');

        $agence = $this->agenceModel->findById($id);

        $this->assertGreaterThan(0, $id);
        $this->assertNotNull($agence);
        $this->assertSame('Ville test', $agence['nom']);
    }

    public function testCreateRejectsDuplicateName(): void
    {
        $this->agenceModel->create('Ville test');

        $this->expectException(PDOException::class);

        $this->agenceModel->create('Ville test');
    }

    public function testUpdateRenamesAgence(): void
    {
        $id = $this->agenceModel->create('Ville test');

        $updated = $this->agenceModel->update($id, 'Ville renommee');
        $agence  = $this->agenceModel->findById($id);

        $this->assertTrue($updated);
        $this->assertNotNull($agence);
        $this->assertSame('Ville renommee', $agence['nom']);
    }

    public function testDeleteRemovesAgence(): void
    {
        $id = $this->agenceModel->create('Ville test');

        $deleted = $this->agenceModel->delete($id);

        $this->assertTrue($deleted);
        $this->assertNull($this->agenceModel->findById($id));
    }

    public function testDeleteUnknownAgenceReturnsFalse(): void
    {
        $this->assertFalse($this->agenceModel->delete(0));
    }

    public function testExistsByName(): void
    {
        $id = $this->agenceModel->create('Ville test');

        $this->assertTrue($this->agenceModel->existsByName('Ville test'));
        // En ignorant l'agence elle-même (cas de la modification)
        $this->assertFalse($this->agenceModel->existsByName('Ville test', $id));
        $this->assertFalse($this->agenceModel->existsByName('Nom inexistant'));
    }
}