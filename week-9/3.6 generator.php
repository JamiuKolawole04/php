<?php

declare(strict_types = 1);

namespace App\Controllers;

class GeneratorExampleController
{
    public function __construct()
    {
    }

    public function index()
    {
        $numbers = range(1, 10);

        echo '<pre>';
        print_r($numbers);
        echo '</pre>';
    }
}