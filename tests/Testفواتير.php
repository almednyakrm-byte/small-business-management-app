<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testفواتير extends TestCase
{
    private MockObject $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
    }

    public function testGetAllفواتير(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'فواتير 1'],
                ['id' => 2, 'name' => 'فواتير 2'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM فواتير')
            ->willReturn($stmt);

        $فواتير = new فواتير($this->pdo);
        $result = $فواتير->getAllفواتير();

        $this->assertCount(2, $result);
    }

    public function testGetفواتيرById(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);
        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'فواتير 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM فواتير WHERE id = ?')
            ->willReturn($stmt);

        $فواتير = new فواتير($this->pdo);
        $result = $فواتير->getفواتيرById(1);

        $this->assertEquals(['id' => 1, 'name' => 'فواتير 1'], $result);
    }

    public function testCreateفواتير(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['name' => 'فواتير 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO فواتير (name) VALUES (?)')
            ->willReturn($stmt);

        $فواتير = new فواتير($this->pdo);
        $result = $فواتير->createفواتير(['name' => 'فواتير 1']);

        $this->assertTrue($result);
    }

    public function testUpdateفواتير(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['name' => 'فواتير 1', 'id' => 1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE فواتير SET name = ? WHERE id = ?')
            ->willReturn($stmt);

        $فواتير = new فواتير($this->pdo);
        $result = $فواتير->updateفواتير(1, ['name' => 'فواتير 1']);

        $this->assertTrue($result);
    }

    public function testDeleteفواتير(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM فواتير WHERE id = ?')
            ->willReturn($stmt);

        $فواتير = new فواتير($this->pdo);
        $result = $فواتير->deleteفواتير(1);

        $this->assertTrue($result);
    }
}

class فواتير
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllفواتير(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM فواتير');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getفواتيرById(int $id): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM فواتير WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createفواتير(array $data): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO فواتير (name) VALUES (?)');
        return $stmt->execute($data);
    }

    public function updateفواتير(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare('UPDATE فواتير SET name = ? WHERE id = ?');
        return $stmt->execute(array_merge($data, ['id' => $id]));
    }

    public function deleteفواتير(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM فواتير WHERE id = ?');
        return $stmt->execute([$id]);
    }
}