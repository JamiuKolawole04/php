<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Events\Dispatcher;
use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;

$files = new Filesystem();

$blade = new BladeCompiler($files, __DIR__ . '/cache');

$engines = new EngineResolver();
$engines->register('blade', function () use ($blade, $files) {
    return new CompilerEngine($blade, $files);
});

$views = new Factory(
    $engines,
    new FileViewFinder($files, [__DIR__ . '/views']),
    new Dispatcher(),
);

$invoices = [
    ['invoice_number' => 'INV-1001', 'amount' => 45, 'paid' => true],
    ['invoice_number' => 'INV-1002', 'amount' => 150, 'paid' => false],
];

echo $views->make('invoices', ['invoices' => $invoices])->render();
