<?php

class Food
{
}

class AnimalFood extends Food
{
}

class Animal
{
    public $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function eat(AnimalFood $food): void
    {
        echo $this->name . ' eats ' . get_class($food) . PHP_EOL;
    }
}

class Dog extends Animal
{
    public function eat(Food $food): void
    {
        echo $this->name . ' eats ' . get_class($food) . PHP_EOL;
    }
}

class AnimalShelter
{
    public function adopt(): Animal
    {
        return new Animal('Pet');
    }
}

class DogShelter extends AnimalShelter
{
    public function adopt(): Dog
    {
        return new Dog('Dog');
    }
}

$animal = new Animal('Animal');
$dog = new Dog('Rex');
$shelter = new DogShelter();

$animal->eat(new AnimalFood());
$dog->eat(new Food());

echo 'Adopted: ' . get_class($shelter->adopt()) . PHP_EOL;
