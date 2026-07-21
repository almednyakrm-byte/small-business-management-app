<?php

declare(strict_types=1);

namespace App\Tests;

use App\عملاء\Controller\عملاءController;
use App\عملاء\Repository\عملاءRepository;
use PHPUnit\Framework\TestCase;
use Prophecy\Prophecy\ObjectProphecy;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamInterface;

class Testعملاء extends TestCase
{
    private ObjectProphecy $repository;
    private ObjectProphecy $request;
    private ObjectProphecy $response;
    private ObjectProphecy $stream;
    private عملاءController $controller;

    protected function setUp(): void
    {
        $this->repository = $this->prophesize(عملاءRepository::class);
        $this->request = $this->prophesize(ServerRequestInterface::class);
        $this->response = $this->prophesize(ResponseInterface::class);
        $this->stream = $this->prophesize(StreamInterface::class);
        $this->controller = new عملاءController($this->repository->reveal());
    }

    public function testGetAllعملاء(): void
    {
        $this->request->getMethod()->willReturn('GET');
        $this->request->getUri()->willReturn('/عملاء');
        $this->repository->findAll()->willReturn([
            ['id' => 1, 'name' => 'عميل 1'],
            ['id' => 2, 'name' => 'عميل 2'],
        ]);

        $response = $this->controller->handle($this->request->reveal());
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testGetعملاءById(): void
    {
        $this->request->getMethod()->willReturn('GET');
        $this->request->getUri()->willReturn('/عملاء/1');
        $this->repository->find(1)->willReturn(['id' => 1, 'name' => 'عميل 1']);

        $response = $this->controller->handle($this->request->reveal());
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreateعملاء(): void
    {
        $this->request->getMethod()->willReturn('POST');
        $this->request->getUri()->willReturn('/عملاء');
        $this->request->getParsedBody()->willReturn(['name' => 'عميل جديد']);
        $this->repository->create(['name' => 'عميل جديد'])->willReturn(['id' => 3, 'name' => 'عميل جديد']);

        $response = $this->controller->handle($this->request->reveal());
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateعملاء(): void
    {
        $this->request->getMethod()->willReturn('PUT');
        $this->request->getUri()->willReturn('/عملاء/1');
        $this->request->getParsedBody()->willReturn(['name' => 'عميل محدث']);
        $this->repository->update(1, ['name' => 'عميل محدث'])->willReturn(['id' => 1, 'name' => 'عميل محدث']);

        $response = $this->controller->handle($this->request->reveal());
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteعملاء(): void
    {
        $this->request->getMethod()->willReturn('DELETE');
        $this->request->getUri()->willReturn('/عملاء/1');
        $this->repository->delete(1)->willReturn(true);

        $response = $this->controller->handle($this->request->reveal());
        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}