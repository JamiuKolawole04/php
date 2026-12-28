<?php

class Weight
{
    public function __construct(public readonly int $pounds)
    {
        if ($pounds <= 0) {
            throw new InvalidArgumentException('Weight must be greater than zero.');
        }
    }

    public function add(int $pounds): self
    {
        return new self($this->pounds + $pounds);
    }

    public function equalTo(Weight $other): bool
    {
        return $this->pounds === $other->pounds;
    }
}

$first = new Weight(6);
$second = $first->add(2);

echo 'First weight: ' . $first->pounds . ' lb' . PHP_EOL;
echo 'Second weight: ' . $second->pounds . ' lb' . PHP_EOL;
echo 'Same value: ' . ($first->equalTo(new Weight(6)) ? 'Yes' : 'No') . PHP_EOL;

try {
    new Weight(0);
} catch (InvalidArgumentException $error) {
    echo 'Error: ' . $error->getMessage() . PHP_EOL;
}
