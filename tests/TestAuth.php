<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $connection;

    protected function setUp(): void
    {
        $this->connection = $this->createMock(Connection::class);
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository);

        $this->connection->method('connect')->willReturn($this->connection);
        $this->connection->method('getWrappedConnection')->willReturn($this->connection);
        $this->connection->method('fetchAll')->willReturn([
            ['id' => 1, 'username' => 'test', 'password' => 'test'],
        ]);
    }

    public function testLoginSuccess()
    {
        $this->authRepository->method('getUserByUsername')->willReturn(new User(1, 'test', 'test'));

        $result = $this->authService->login('test', 'test');

        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $this->authRepository->method('getUserByUsername')->willReturn(null);

        $result = $this->authService->login('test', 'test');

        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $this->connection->method('insert')->willReturn(true);

        $result = $this->authService->register('test', 'test');

        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $this->connection->method('insert')->willReturn(false);

        $result = $this->authService->register('test', 'test');

        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that the `login` method returns `true` when the username and password are correct.
- `testLoginFailure`: Tests that the `login` method returns `false` when the username and password are incorrect.
- `testRegisterSuccess`: Tests that the `register` method returns `true` when the user is successfully registered.
- `testRegisterFailure`: Tests that the `register` method returns `false` when the user registration fails.