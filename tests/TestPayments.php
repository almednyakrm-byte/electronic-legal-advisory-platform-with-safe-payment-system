<?php

declare(strict_types=1);

namespace App\Tests;

use App\Payments;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestPayments extends TestCase
{
    private Payments $payments;
    private PDO|MockObject $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->payments = new Payments($this->pdo);
    }

    public function testGetPayments(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'amount' => 10.99],
                ['id' => 2, 'amount' => 5.99],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM payments')
            ->willReturn($stmt);

        $result = $this->payments->getPayments();
        $this->assertCount(2, $result);
    }

    public function testGetPaymentById(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);
        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'amount' => 10.99]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM payments WHERE id = ?')
            ->willReturn($stmt);

        $result = $this->payments->getPaymentById(1);
        $this->assertEquals(1, $result['id']);
    }

    public function testCreatePayment(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([10.99]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO payments (amount) VALUES (?)')
            ->willReturn($stmt);

        $result = $this->payments->createPayment(10.99);
        $this->assertTrue($result);
    }

    public function testUpdatePayment(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1, 10.99]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE payments SET amount = ? WHERE id = ?')
            ->willReturn($stmt);

        $result = $this->payments->updatePayment(1, 10.99);
        $this->assertTrue($result);
    }

    public function testDeletePayment(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM payments WHERE id = ?')
            ->willReturn($stmt);

        $result = $this->payments->deletePayment(1);
        $this->assertTrue($result);
    }
}