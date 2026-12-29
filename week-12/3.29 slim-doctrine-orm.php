<?php

require __DIR__ . '/vendor/autoload.php';

use DI\Container;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Factory\AppFactory;

#[ORM\Entity]
#[ORM\Table(name: 'invoices')]
class Invoice
{
    #[ORM\Id]
    #[ORM\Column(type: 'integer')]
    #[ORM\GeneratedValue]
    private int $id;

    #[ORM\Column(type: 'string')]
    private string $invoiceNumber;

    #[ORM\Column(type: 'integer')]
    private int $amount;

    public function __construct(string $invoiceNumber, int $amount)
    {
        $this->invoiceNumber = $invoiceNumber;
        $this->amount = $amount;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getInvoiceNumber(): string
    {
        return $this->invoiceNumber;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }
}

class Config
{
    public function __construct(
        public readonly array $database = [
            'driver' => 'pdo_sqlite',
            'memory' => true,
        ],
    ) {
    }
}

class InvoiceService
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function create(string $invoiceNumber, int $amount): void
    {
        $invoice = new Invoice($invoiceNumber, $amount);

        $this->entityManager->persist($invoice);
        $this->entityManager->flush();
    }

    public function all(): array
    {
        return $this->entityManager->getRepository(Invoice::class)->findAll();
    }
}

class InvoiceController
{
    public function __construct(private InvoiceService $service)
    {
    }

    public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $this->service->create('INV-1001', 150);

        $invoices = array_map(function (Invoice $invoice) {
            return [
                'id' => $invoice->getId(),
                'invoice_number' => $invoice->getInvoiceNumber(),
                'amount' => $invoice->getAmount(),
            ];
        }, $this->service->all());

        $response->getBody()->write(json_encode($invoices, JSON_PRETTY_PRINT));

        return $response->withHeader('Content-Type', 'application/json');
    }
}

$container = new Container();

$container->set(Config::class, new Config());

$container->set(EntityManagerInterface::class, function () use ($container) {
    $ormConfig = ORMSetup::createAttributeMetadataConfiguration([__DIR__], true);
    $connection = DriverManager::getConnection($container->get(Config::class)->database, $ormConfig);
    $entityManager = new EntityManager($connection, $ormConfig);

    $schemaTool = new SchemaTool($entityManager);
    $schemaTool->createSchema([
        $entityManager->getClassMetadata(Invoice::class),
    ]);

    return $entityManager;
});

AppFactory::setContainer($container);

$app = AppFactory::create();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

$app->get('/invoices', InvoiceController::class . ':index');

$app->run();
