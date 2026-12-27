<?php

require __DIR__ . '/vendor/autoload.php';

use App\Entity\Invoice;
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

$invoiceData = [
    ['INV-1001', 50, InvoiceStatus::Paid, '2022-01-10'],
    ['INV-1002', 150, InvoiceStatus::Pending, '2022-01-11'],
    ['INV-1003', 250, InvoiceStatus::Paid, '2022-01-12'],
];

foreach ($invoiceData as [$number, $amount, $status, $date]) {
    $invoice = (new Invoice())
        ->setInvoiceNumber($number)
        ->setAmount($amount)
        ->setStatus($status)
        ->setCreatedAt(new DateTime($date));

    $entityManager->persist($invoice);
}

$entityManager->flush();

$invoices = $entityManager->createQueryBuilder()
    ->select('i')
    ->from(Invoice::class, 'i')
    ->where('i.amount > :amount')
    ->setParameter('amount', 100)
    ->orderBy('i.amount', 'DESC')
    ->getQuery()
    ->getResult();

foreach ($invoices as $invoice) {
    echo $invoice->getInvoiceNumber() . ' - ' . $invoice->getAmount() . PHP_EOL;
}
