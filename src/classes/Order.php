<?php 
namespace OOP\src\classes; //classes/Order.php

use OOP\src\Interfaces\OrderInterface; // Include the OrderInterface

class Order implements OrderInterface{

    /**
     * @var string -> description
     * @var float ->  total Price
     */
        private string $description;  
        private float $total;

        /**  Put constructor
         * @param string $description
         * @param float $total
         */
        public function __construct(string $description, float $total)
        {
            $this->description = $description;
            $this->total = $total;
        }
        
        /** Get total price
         * @return float
         *
         */
        public function getTotal(): float
        {
            
            return $this->total;
        }

        /** Get description
         * @return string
         *
         */
        public function getDescription(): string
        {
            
            return $this->description;
        }
}