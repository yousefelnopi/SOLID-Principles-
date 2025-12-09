<?php

namespace OOP\src\services;

/** PaymentProcessor.php */

use OOP\src\classes\Order;

/** OrderInterface.php */

use OOP\src\interfaces\OrderInterface;

/** PaymentType.php */

use OOP\src\interfaces\PaymentType;

class PaymentProcessor
{  // PaymentProcessor class

    /**  
     * @var Order
     * @var PaymentType
     *  */
    private OrderInterface $order;
    private PaymentType $paymentType;

    /** Constructor
     * @param OrderInterface $order
     * @param PaymentType $paymentType
     */
    public function __construct(OrderInterface $order, PaymentType $paymentType)
    {
        $this->order = $order;
        $this->paymentType = $paymentType;
    }

    /** Process payment
     * @return string
     * Do The payment processing
     */

    public function process(): string
    {
        $amount = $this->order->getTotal();

        $description = $this->order->getDescription();

        return $this->paymentType->pay($amount) . " for order: " . $description;
    }
}
