// File: TestLawyers.php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\LawyersController;
use App\Repository\LawyersRepository;
use App\Service\LawyersService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestLawyers extends TestCase
{
    private $lawyersController;
    private $lawyersRepository;
    private $lawyersService;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(\PDO::class);
        $this->lawyersRepository = $this->createMock(LawyersRepository::class);
        $this->lawyersService = $this->createMock(LawyersService::class);
        $this->lawyersController = new LawyersController($this->lawyersRepository, $this->lawyersService);
    }

    public function testGetLawyers(): void
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM lawyers')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->lawyersRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->lawyersController->getLawyers();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostLawyer(): void
    {
        $request = new Request([], [], [], [], [], ['_method' => 'POST']);
        $request->request->set('name', 'John Doe');
        $request->request->set('email', 'john@example.com');

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO lawyers (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->lawyersService->expects($this->once())
            ->method('createLawyer')
            ->with('John Doe', 'john@example.com')
            ->willReturn(true);

        $response = $this->lawyersController->postLawyer($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutLawyer(): void
    {
        $request = new Request([], [], [], [], [], ['_method' => 'PUT']);
        $request->request->set('id', 1);
        $request->request->set('name', 'Jane Doe');
        $request->request->set('email', 'jane@example.com');

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE lawyers SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->lawyersService->expects($this->once())
            ->method('updateLawyer')
            ->with(1, 'Jane Doe', 'jane@example.com')
            ->willReturn(true);

        $response = $this->lawyersController->putLawyer($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteLawyer(): void
    {
        $request = new Request([], [], [], [], [], ['_method' => 'DELETE']);
        $request->request->set('id', 1);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM lawyers WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->lawyersService->expects($this->once())
            ->method('deleteLawyer')
            ->with(1)
            ->willReturn(true);

        $response = $this->lawyersController->deleteLawyer($request);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// File: LawyersController.php

namespace App\Controller;

use App\Repository\LawyersRepository;
use App\Service\LawyersService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class LawyersController
{
    private $lawyersRepository;
    private $lawyersService;

    public function __construct(LawyersRepository $lawyersRepository, LawyersService $lawyersService)
    {
        $this->lawyersRepository = $lawyersRepository;
        $this->lawyersService = $lawyersService;
    }

    public function getLawyers(): Response
    {
        $lawyers = $this->lawyersRepository->findAll();
        return new Response(json_encode($lawyers));
    }

    public function postLawyer(Request $request): Response
    {
        $name = $request->request->get('name');
        $email = $request->request->get('email');
        $this->lawyersService->createLawyer($name, $email);
        return new Response('', Response::HTTP_CREATED);
    }

    public function putLawyer(Request $request): Response
    {
        $id = $request->request->get('id');
        $name = $request->request->get('name');
        $email = $request->request->get('email');
        $this->lawyersService->updateLawyer($id, $name, $email);
        return new Response('', Response::HTTP_OK);
    }

    public function deleteLawyer(Request $request): Response
    {
        $id = $request->request->get('id');
        $this->lawyersService->deleteLawyer($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}