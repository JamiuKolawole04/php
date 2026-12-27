<?php

require __DIR__ . '/vendor/autoload.php';

use App\Entity\Invoice;
use App\Entity\InvoiceItem;
use App\Entity\InvoiceStatus;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;

$config = ORMSetup::createAttributeMetadataConfiguration(
    paths: [__DIR__ . '/entity'],
    isDevMode: true,
);

$connection = DriverManager::getConnection([
    'driver' => 'pdo_sqlite',
    'memory' => true,
], $config);

$entityManager = new EntityManager($connection, $config);

$schemaTool = new SchemaTool($entityManager);
$schemaTool->createSchema($entityManager->getMetadataFactory()->getAllMetadata());

$invoice = (new Invoice())
    ->setInvoiceNumber('INV-1001')
    ->setAmount(45)
    ->setStatus(InvoiceStatus::Pending)
    ->setCreatedAt(new DateTime('2022-01-10'));

$items = [
    ['Web Hosting', 1, 15],
    ['Domain Name', 1, 10],
    ['SSL Certificate', 1, 20],
];

foreach ($items as [$description, $quantity, $unitPrice]) {
    $item = (new InvoiceItem())
        ->setDescription($description)
        ->setQuantity($quantity)
        ->setUnitPrice($unitPrice);

    $invoice->addItem($item);
}

$entityManager->persist($invoice);

echo 'Invoices in database before flush: ' . $connection->fetchOne('SELECT COUNT(*) FROM invoices') . PHP_EOL;

$entityManager->flush();

echo 'Invoice saved with ID: ' . $invoice->getId() . PHP_EOL;
echo 'Unit of work size after flush: ' . $entityManager->getUnitOfWork()->size() . PHP_EOL;

$foundInvoice = $entityManager->find(Invoice::class, $invoice->getId());

echo 'Found invoice: ' . $foundInvoice->getInvoiceNumber() . PHP_EOL;
echo 'Status: ' . $foundInvoice->getStatus()->value . PHP_EOL;
echo 'Items: ' . $foundInvoice->getItems()->count() . PHP_EOL;

$foundInvoice->setStatus(InvoiceStatus::Paid);
$firstItem = $foundInvoice->getItems()->first();
$firstItem->setDescription('Managed Web Hosting');

$entityManager->flush();

echo 'Updated status: ' . $foundInvoice->getStatus()->value . PHP_EOL;
echo 'Updated first item: ' . $firstItem->getDescription() . PHP_EOL;

$invoiceId = $foundInvoice->getId();
$entityManager->remove($foundInvoice);
$entityManager->flush();

echo 'Invoice after remove: ' . ($entityManager->find(Invoice::class, $invoiceId) === null ? 'not found' : 'still exists') . PHP_EOL;
echo 'Invoice items left: ' . $connection->fetchOne('SELECT COUNT(*) FROM invoice_items') . PHP_EOL;
