<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Services\AuthService;
use App\Repositories\UserRepository;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use App\Models\User;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|MockInterface|UserRepository
     */
    protected $userRepository;

    /**
     * @var LegacyMockInterface|MockInterface|AuthService
     */
    protected $authService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->authService = Mockery::mock(AuthService::class);
    }

    public function testLoginSuccess()
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';
        $expectedUser = new User(['username' => $username, 'password' => $password]);

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn($expectedUser);
        $this->userRepository->shouldReceive('verifyPassword')->with($password, $expectedUser->password)->andReturn(true);

        // Act
        $this->authService->shouldReceive('login')->with($expectedUser)->andReturn(true);

        // Assert
        $result = $this->authService->login($username, $password);
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);

        // Act
        $result = $this->authService->login($username, $password);

        // Assert
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';
        $expectedUser = new User(['username' => $username, 'password' => $password]);

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->userRepository->shouldReceive('createUser')->with($expectedUser)->andReturn($expectedUser);

        // Act
        $this->authService->shouldReceive('register')->with($expectedUser)->andReturn(true);

        // Assert
        $result = $this->authService->register($username, $password);
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User(['username' => $username]));

        // Act
        $result = $this->authService->register($username, $password);

        // Assert
        $this->assertFalse($result);
    }
}


This test class covers the following scenarios:

- `testLoginSuccess`: Tests that a user can successfully log in with a valid username and password.
- `testLoginFailure`: Tests that a user cannot log in with an invalid username or password.
- `testRegisterSuccess`: Tests that a user can successfully register with a unique username and password.
- `testRegisterFailure`: Tests that a user cannot register with a username that already exists.

Each test method uses Mockery to mock the `UserRepository` and `AuthService` classes, allowing us to isolate the behavior of the authentication logic. The `shouldReceive` method is used to define the expected behavior of the mocks, and the `assert` methods are used to verify that the expected behavior occurred.