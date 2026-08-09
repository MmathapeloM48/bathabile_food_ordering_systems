```php id="r5xq3m"
<?php

include "../includes/db_connect.php";


/* PAID ORDERS */

$paid_orders_result = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM orders
WHERE payment_status = 'Paid'
");

$paid_orders = mysqli_fetch_assoc($paid_orders_result)['total'];


/* AWAITING EFT */

$awaiting_orders_result = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM orders
WHERE payment_status = 'Awaiting Payment'
");

$awaiting_orders = mysqli_fetch_assoc($awaiting_orders_result)['total'];


/* PENDING PAYMENTS */

$pending_orders_result = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM orders
WHERE payment_status = 'Pending'
");

$pending_orders = mysqli_fetch_assoc($pending_orders_result)['total'];


/* TOTAL PAID */

$total_paid_result = mysqli_query($conn, "
SELECT COALESCE(SUM(total_amount), 0) AS total
FROM orders
WHERE payment_status = 'Paid'
");

$total_paid = mysqli_fetch_assoc($total_paid_result)['total'];


/* TOTAL AWAITING PAYMENT */

$total_awaiting_result = mysqli_query($conn, "
SELECT COALESCE(SUM(total_amount), 0) AS total
FROM orders
WHERE payment_status = 'Awaiting Payment'
");

$total_awaiting = mysqli_fetch_assoc($total_awaiting_result)['total'];

?>

<!DOCTYPE html>
<html>

<head>

    <title>Payment Overview</title>

    <style>

        body{
            font-family:Arial,sans-serif;
            background:#f5f5f5;
            padding:20px;
        }

        h2{
            color:#8B0000;
        }

        .payment-container{
            display:flex;
            flex-wrap:wrap;
            gap:20px;
            margin-top:30px;
        }

        .payment-card{
            background:white;
            width:220px;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            text-align:center;
        }

        .payment-card h3{
            color:#8B0000;
            margin-bottom:15px;
        }

        .payment-card p{
            font-size:24px;
            font-weight:bold;
        }

        button{
            background:#8B0000;
            color:white;
            border:none;
            padding:10px 18px;
            cursor:pointer;
            border-radius:5px;
        }

        button:hover{
            background:#550000;
        }

        a{
            text-decoration:none;
        }

    </style>

</head>

<body>

<h2>💰 Payment Overview</h2>

<p>
Overview of customer payment statuses and amounts.
</p>


<div class="payment-container">


    <!-- PAID ORDERS -->

    <div class="payment-card">

        <h3>Paid Orders</h3>

        <p>
            <?php echo $paid_orders; ?>
        </p>

    </div>


    <!-- AWAITING EFT -->

    <div class="payment-card">

        <h3>Awaiting EFT</h3>

        <p>
            <?php echo $awaiting_orders; ?>
        </p>

    </div>


    <!-- PENDING PAYMENTS -->

    <div class="payment-card">

        <h3>Pending Payments</h3>

        <p>
            <?php echo $pending_orders; ?>
        </p>

    </div>


    <!-- TOTAL PAID -->

    <div class="payment-card">

        <h3>Total Paid</h3>

        <p>
            R<?php echo number_format($total_paid,2); ?>
        </p>

    </div>


    <!-- TOTAL AWAITING -->

    <div class="payment-card">

        <h3>Awaiting Payment</h3>

        <p>
            R<?php echo number_format($total_awaiting,2); ?>
        </p>

    </div>


</div>


<br><br>


<a href="index.php">

<button>

← Back to Dashboard

</button>

</a>

</body>

</html>
```
