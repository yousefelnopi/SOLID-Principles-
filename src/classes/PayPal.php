<?php 
namespace OOP\src\classes; // Belongs to the namespace [OOP\src\classes]

use OOP\src\Interfaces\PaymentType; // Implements the PaymentType interface

class PayPal implements PaymentType{
    
    // Implements the pay method from PaymentType interface
    public function pay(float $amount): string  
    {
        return "Paid $$amount visa PayPal.";
    }

}
