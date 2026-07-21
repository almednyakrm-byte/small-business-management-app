<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\DefaatsController;
use App\Repository\DefaatsRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestDefaats extends TestCase
{
    private $controller;
    private $repository;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(DefaatsRepository::class);
        $this->controller = new DefaatsController($this->repository);
    }

    public function testGetDefaats()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Defaats 1'],
                ['id' => 2, 'name' => 'Defaats 2'],
            ]);

        $request = new Request();
        $response = $this->controller->getDefaats($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPostDefaats()
    {
        $this->repository->expects($this->once())
            ->method('save')
            ->with(['name' => 'Defaats 3']);

        $request = new Request([], [], ['name' => 'Defaats 3']);
        $response = $this->controller->postDefaats($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPutDefaats()
    {
        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'Defaats 1 updated']);

        $request = new Request([], [], ['name' => 'Defaats 1 updated']);
        $response = $this->controller->putDefaats(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteDefaats()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $request = new Request();
        $response = $this->controller->deleteDefaats(1, $request);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file includes four test methods for the CRUD API operations on the 'دفعات' module:

- `testGetDefaats`: Tests the GET request to retrieve all 'دفعات' records.
- `testPostDefaats`: Tests the POST request to create a new 'دفعات' record.
- `testPutDefaats`: Tests the PUT request to update an existing 'دفعات' record.
- `testDeleteDefaats`: Tests the DELETE request to delete a 'دفعات' record.

Each test method uses the `createMock` method to create a mock object for the `DefaatsRepository` class, which is used to simulate the database operations. The `expects` method is used to specify the expected method calls on the mock object, and the `willReturn` method is used to specify the expected return values.