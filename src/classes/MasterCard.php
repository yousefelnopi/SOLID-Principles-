<?php
namespace OOP\src\classes; // Belongs to the namespace [OOP\src\classes]

use OOP\src\Interfaces\PaymentType;  // Implements the PaymentType interface

class MasterCard implements PaymentType{  

    public function pay(float $amount): string  // Implements the pay method from PaymentType interface
    {
        return "Paid $$amount via MasterCard.";
    }

}