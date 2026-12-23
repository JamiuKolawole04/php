<?php

class Invoice
{
}

$invoice = new Invoice();
$map = new WeakMap();

$map[$invoice] = ["a" => 1, "b" => 2];

print_r($map[$invoice]);
