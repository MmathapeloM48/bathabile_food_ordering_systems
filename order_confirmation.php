<?php

session_start();

include "includes/header.php";

/*
|--------------------------------------------------------------------------
| Load private banking details from .env
|--------------------------------------------------------------------------
*/

$envFile = __DIR__ . '/.env';

if (file_exists($envFile)) {

    $envLines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($envLines as $line) {

        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        if (strpos($line, '=') !== false) {

            list($key, $value) = explode('=', $line, 2);

            $key = trim($key);
            $value = trim($value);

            $_ENV[$key] = $value;
        }
    }
}

/*
|--------------------------------------------------------------------------
| Get banking details
|--------------------------------------------------------------------------
*/

$bankName = $_ENV['BANK_NAME'] ?? '';
$accountHolder = $_ENV['ACCOUNT_HOLDER'] ?? '';
$accountNumber = $_ENV['ACCOUNT_NUMBER'] ?? '';
$payShapNumber = $_ENV['PAYSHAP_NUMBER'] ?? '';


/*
|--------------------------------------------------------------------------
| Check order
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['last_order'])) {

    header("Location: index.php");
    exit();

}

$order = $_SESSION['last_order'];

?>

<main>

<section class="menu">

<h2>🎉 Order Confirmation</h2>

<div class="menu-card">

<h3>Thank you for your order!</h3>

<p>

<strong>Order Number:</strong>

#<?php echo htmlspecialchars($order['order_id']); ?>

</p>

<p>

<strong>Customer:</strong>

<?php echo htmlspecialchars($order['name']); ?>

</p>

<p>

<strong>Phone:</strong>

<?php echo htmlspecialchars($order['phone']); ?>

</p>

<p>

<strong>Order Type:</strong>

<?php echo htmlspecialchars($order['order_type']); ?>

</p>


<?php if ($order['order_type'] == "Delivery") { ?>

<p>

<strong>Delivery Address:</strong><br>

<?php echo htmlspecialchars($order['address']); ?>

</p>

<?php } ?>


<hr>


<h3>Items Ordered</h3>


<?php

foreach ($order['items'] as $item) {

?>

<p>

✔ <?php echo htmlspecialchars($item['item_name']); ?>

x <?php echo $item['quantity']; ?>

-

R<?php echo number_format(
    $item['price'] * $item['quantity'],
    2
); ?>

</p>

<?php

}

?>


<hr>


<h2>

Total:

R<?php echo number_format($order['total'], 2); ?>

</h2>


<p>

<strong>Payment Method:</strong>

<?php

if ($order['payment_method'] == "EFT Before Delivery") {

    echo "EFT Payment";

}

elseif ($order['payment_method'] == "Cash on Delivery") {

    echo "Cash on Collection or Delivery";

}

elseif ($order['payment_method'] == "EFT on Delivery") {

    echo "EFT on Collection or Delivery";

}

?>

</p>


<p>

<strong>Payment Status:</strong>

<?php echo htmlspecialchars($order['payment_status']); ?>

</p>


<?php if ($order['payment_method'] == "EFT Before Delivery") { ?>

<hr>

<h3>🏦 EFT Payment Details</h3>

<p>

Please make your EFT payment using your

<strong>
Order Number #<?php echo htmlspecialchars($order['order_id']); ?>
</strong>

as the payment reference.

</p>


<p>

<strong>Bank:</strong>

<?php echo htmlspecialchars($bankName); ?>

</p>


<p>

<strong>Account Holder:</strong>

<?php echo htmlspecialchars($accountHolder); ?>

</p>


<p>

<strong>Account Number:</strong>

<?php echo htmlspecialchars($accountNumber); ?>

</p>


<p>

<strong>PayShap Number:</strong>

<?php echo htmlspecialchars($payShapNumber); ?>

</p>


<p>

<strong>Amount to Pay:</strong>

R<?php echo number_format($order['total'], 2); ?>

</p>


<p>

<strong>Important:</strong>

Your order will remain awaiting payment until the EFT has been confirmed.

</p>

<?php } ?>


<?php if ($order['payment_method'] == "Cash on Delivery") { ?>

<hr>

<p>

<strong>Payment Instructions:</strong>

Please have the order total ready for payment when your order is collected or delivered.

</p>

<?php } ?>


<?php if ($order['payment_method'] == "EFT on Delivery") { ?>

<hr>

<p>

<strong>Payment Instructions:</strong>

You can make your EFT payment when your order is collected or delivered.

</p>

<?php } ?>


<br>

<a href="index.php">

<button>

Back to Home

</button>

</a>


</div>

</section>

</main>


<?php

unset($_SESSION['last_order']);

include "includes/footer.php";

?>

