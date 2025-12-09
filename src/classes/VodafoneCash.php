<?php 
namespace OOP\src\classes;

use OOP\src\Interfaces\PaymentType;

class VodafoneCash implements PaymentType{

    // Implements the pay method from PaymentType interface
    
    public function pay(float $amount): string 
    {
        return "Paid $$amount via Vodafone Cash.";
    }

}