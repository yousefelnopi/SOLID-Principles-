<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/process.php';


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Form</title>
    <link rel="stylesheet" href="style.css">
    
</head>

<body>
    <h1>Payment Form</h1>
    <form action="process.php" method="POST">
        <label>Product Description:</label>
        <input type="text" name="description" required placeholder="Type Description">

        <label>Price:</label>
        <input type="number" name="price" required placeholder="Price">

        <label>Payment Method:</label>
        <select name="payment_method" required>
            <option value="PayPal">PayPal</option>
            <option value="MasterCard">MasterCard</option>
            <option value="VodafoneCash">VodafoneCash</option>
        </select>

        <button type="submit">Pay Now</button>
    </form>

    <?php if (!empty($_SESSION['sales'])): ?>
        <h2 style="text-align:center;">Sales</h2>
        <table border="1" cellpadding="10" cellspacing="0" style="margin:auto; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Payment Method</th>
                    <th>Message</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['sales'] as $index => $sale): ?>
                    <tr>
                        <td><?= htmlspecialchars($sale['description']) ?></td>
                        <td>$<?= number_format($sale['price'], 2) ?></td>
                        <td><?= $sale['payment_method'] ?></td>
                        <td><?= $sale['message'] ?></td>

                        <td>
                            <form method="POST" style="margin:0;">
                                <input type="hidden" name="delete_index" value="<?= $index ?>">
                                <button type="submit" name="delete_row" class="delete-btn">×</button>
                            </form>
                        </td>


                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>

</html>