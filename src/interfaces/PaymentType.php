<?php
namespace OOP\src\Interfaces;

interface PaymentType { // The PaymentType interface

    public function pay(float $amount): string;
    
}
