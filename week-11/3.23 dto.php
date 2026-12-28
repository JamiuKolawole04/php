<?php

class ProductDto
{
    public function __construct(
        public readonly string $name,
        public readonly float $price,
    ) {
    }
}

$apiResponse = [
    'product_name' => 'Keyboard',
    'product_price' => '49.99',
];

$product = new ProductDto(
    $apiResponse['product_name'],
    (float) $apiResponse['product_price'],
);

echo 'Product: ' . $product->name . PHP_EOL;
echo 'Price: ' . $product->price . PHP_EOL;
