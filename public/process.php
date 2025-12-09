<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../vendor/autoload.php';

use OOP\src\classes\PayPal;
use OOP\src\classes\MasterCard;
use OOP\src\classes\VodafoneCash;
use OOP\src\classes\Order;
use OOP\src\services\PaymentProcessor;

/**
 * @var array $sales
 * تأكد من تهيئة مصفوفة المبيعات في الجلسة*
 */
if (isset($_POST['delete_row'], $_POST['delete_index'])) {
    $index = $_POST['delete_index'];
    if (isset($_SESSION['sales'][$index])) {
        unset($_SESSION['sales'][$index]);
        $_SESSION['sales'] = array_values($_SESSION['sales']); // إعادة ترقيم المفاتيح
    }
    header("Location: index.php"); // إعادة تحميل الصفحة
    exit;
}

// معالجة دفع جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['description'], $_POST['price'], $_POST['payment_method'])) {

    // إنشاء طلب جديد

    $order = new Order($_POST['description'], (float)$_POST['price']);

    $paymentMethodName = $_POST['payment_method'];
    
    // اختيار طريقة الدفع المناسبة
    switch ($paymentMethodName) {
        case 'PayPal':
            $paymentMethod = new PayPal();
            break;
        case 'MasterCard':
            $paymentMethod = new MasterCard();
            break;
        case 'VodafoneCash':
            $paymentMethod = new VodafoneCash();
            break;
        default:
            die('Invalid Payment Method');
    }

    // معالجة الدفع 
    $paymentProcessor = new PaymentProcessor($order, $paymentMethod);
    $resultMessage = $paymentProcessor->process();

    // تخزين النتيجة في الجلسة لعرضها في الجدول
    $_SESSION['sales'][] = [
        'description' => $order->getDescription(),
        'price' => $order->getTotal(),
        'payment_method' => $paymentMethodName,
        'message' => $resultMessage
    ];

    header("Location: index.php"); // إعادة تحميل الصفحة لتحديث الجدول
    exit;
}
