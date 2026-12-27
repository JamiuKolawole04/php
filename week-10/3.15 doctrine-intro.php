<?php

require __DIR__ . '/vendor/autoload.php';

use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Types\Types;

$connection = DriverManager::getConnection([
    'driver' => 'pdo_sqlite',
    'memory' => true,
]);

$connection->executeStatement('
    CREATE TABLE invoices (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        invoice_number TEXT NOT NULL,
        amount INTEGER NOT NULL,
        status TEXT NOT NULL,
        created_at TEXT NOT NULL
    )
');

$invoices = [
    ['INV-1001', 5000, 'paid', '2022-01-10'],
    ['INV-1002', 7500, 'pending', '2022-01-20'],
    ['INV-1003', 1200, 'paid', '2022-02-05'],
    ['INV-1004', 9000, 'pending', '2022-03-15'],
];

foreach ($invoices as $invoice) {
    $connection->executeStatement(
        'INSERT INTO invoices (invoice_number, amount, status, created_at) VALUES (?, ?, ?, ?)',
        $invoice
    );
}

echo 'All invoices:' . PHP_EOL;

foreach ($connection->fetchAllAssociative('SELECT id, invoice_number, amount FROM invoices') as $invoice) {
    echo $invoice['id'] . ' - ' . $invoice['invoice_number'] . ' - ' . $invoice['amount'] . PHP_EOL;
}

echo PHP_EOL . 'Prepared query with named placeholder:' . PHP_EOL;

$statement = $connection->prepare('SELECT * FROM invoices WHERE id = :id');
$statement->bindValue('id', 2);
$invoice = $statement->executeQuery()->fetchAssociative();

echo $invoice['invoice_number'] . ' - ' . $invoice['amount'] . PHP_EOL;

echo PHP_EOL . 'Invoices with IDs 1, 3 and 4:' . PHP_EOL;

$ids = [1, 3, 4];
$rows = $connection->executeQuery(
    'SELECT id, invoice_number FROM invoices WHERE id IN (?)',
    [$ids],
    [ArrayParameterType::INTEGER]
)->fetchAllAssociative();

foreach ($rows as $row) {
    echo $row['id'] . ' - ' . $row['invoice_number'] . PHP_EOL;
}

echo PHP_EOL . 'Invoices created in January 2022:' . PHP_EOL;

$from = new DateTime('2022-01-01');
$to = new DateTime('2022-01-31');
$january = $connection->executeQuery(
    'SELECT invoice_number, created_at FROM invoices WHERE created_at BETWEEN ? AND ?',
    [$from, $to],
    [Types::DATE_MUTABLE, Types::DATE_MUTABLE]
)->fetchAllAssociative();

foreach ($january as $invoice) {
    echo $invoice['invoice_number'] . ' - ' . $invoice['created_at'] . PHP_EOL;
}

echo PHP_EOL . 'Transaction:' . PHP_EOL;

$connection->transactional(function ($connection) {
    $connection->executeStatement(
        'INSERT INTO invoices (invoice_number, amount, status, created_at) VALUES (?, ?, ?, ?)',
        ['INV-1005', 3000, 'paid', '2022-04-01']
    );
});

echo 'Invoice count after transaction: ' . $connection->fetchOne('SELECT COUNT(*) FROM invoices') . PHP_EOL;

echo PHP_EOL . 'Query builder: invoices over 6000' . PHP_EOL;

$queryBuilder = $connection->createQueryBuilder();
$queryBuilder
    ->select('id', 'invoice_number', 'amount')
    ->from('invoices')
    ->where('amount > ?')
    ->setParameter(0, 6000);

echo 'SQL: ' . $queryBuilder->getSQL() . PHP_EOL;

foreach ($queryBuilder->fetchAllAssociative() as $invoice) {
    echo $invoice['id'] . ' - ' . $invoice['invoice_number'] . ' - ' . $invoice['amount'] . PHP_EOL;
}

echo PHP_EOL . 'Schema manager:' . PHP_EOL;

$schemaManager = $connection->createSchemaManager();
echo 'Tables: ' . implode(', ', $schemaManager->listTableNames()) . PHP_EOL;
echo 'Columns: ' . implode(', ', array_keys($schemaManager->listTableColumns('invoices'))) . PHP_EOL;
