<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CasesController;
use App\Repository\CaseRepository;
use App\Service\CaseService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestCases extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(CaseRepository::class);
        $this->service = $this->createMock(CaseService::class);
        $this->controller = new CasesController($this->service);

        $this->repository->method('findAll')->willReturn([]);
        $this->repository->method('findOneById')->willReturn(null);
        $this->repository->method('save')->willReturn(null);
        $this->repository->method('delete')->willReturn(null);

        $this->service->method('getCases')->willReturn($this->repository);
    }

    public function testGetCases(): void
    {
        $request = new Request();
        $response = $this->controller->getCases($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateCase(): void
    {
        $request = new Request([], [], ['case' => ['title' => 'Test Case', 'description' => 'Test Description']]);
        $response = $this->controller->createCase($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateCase(): void
    {
        $request = new Request([], [], ['case' => ['title' => 'Updated Test Case', 'description' => 'Updated Test Description']]);
        $response = $this->controller->updateCase(1, $request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteCase(): void
    {
        $request = new Request();
        $response = $this->controller->deleteCase(1, $request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testGetCaseNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->controller->getCase(1);
    }

    public function testUpdateCaseNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->controller->updateCase(1, new Request());
    }

    public function testDeleteCaseNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->controller->deleteCase(1, new Request());
    }
}



// CasesController.php

namespace App\Controller;

use App\Repository\CaseRepository;
use App\Service\CaseService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class CasesController
{
    private $service;

    public function __construct(CaseService $service)
    {
        $this->service = $service;
    }

    public function getCases(Request $request): Response
    {
        $repository = $this->service->getCases();
        $cases = $repository->findAll();

        return new Response(json_encode($cases));
    }

    public function createCase(Request $request): Response
    {
        $case = $request->request->get('case');
        $repository = $this->service->getCases();
        $repository->save($case);

        return new Response('', Response::HTTP_CREATED);
    }

    public function updateCase(int $id, Request $request): Response
    {
        $case = $request->request->get('case');
        $repository = $this->service->getCases();
        $repository->findOneById($id);
        $repository->save($case);

        return new Response('', Response::HTTP_OK);
    }

    public function deleteCase(int $id, Request $request): Response
    {
        $repository = $this->service->getCases();
        $repository->findOneById($id);
        $repository->delete();

        return new Response('', Response::HTTP_NO_CONTENT);
    }

    public function getCase(int $id): Response
    {
        $repository = $this->service->getCases();
        $case = $repository->findOneById($id);

        if (!$case) {
            throw new NotFoundHttpException('Case not found');
        }

        return new Response(json_encode($case));
    }
}