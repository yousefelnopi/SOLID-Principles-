<?php
namespace OOP\src\Interfaces;

interface OrderInterface { // The OrderInterface

    public function getTotal(): float;

    public function getDescription(): string;

}
