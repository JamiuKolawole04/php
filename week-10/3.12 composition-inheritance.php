<?php

class SalesTaxCalculator
{
    public function calculate($amount)
    {
        return $amount * 0.07;
    }
}

class InvoiceUsingInheritance extends SalesTaxCalculator
{
    public function total($amount)
    {
        return $amount + $this->calculate($amount);
    }
}

class InvoiceUsingComposition
{
    private $taxCalculator;

    public function __construct(SalesTaxCalculator $taxCalculator)
    {
        $this->taxCalculator = $taxCalculator;
    }

    public function total($amount)
    {
        return $amount + $this->taxCalculator->calculate($amount);
    }
}

$amount = 100;

$inheritance = new InvoiceUsingInheritance();
echo 'Inheritance total: ' . $inheritance->total($amount) . PHP_EOL;

$composition = new InvoiceUsingComposition(new SalesTaxCalculator());
echo 'Composition total: ' . $composition->total($amount) . PHP_EOL;
