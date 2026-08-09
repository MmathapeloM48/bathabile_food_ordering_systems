```php
<?php

include "../includes/db_connect.php";


/* ORDERS TODAY */

$today_orders_result = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM orders
WHERE DATE(order_date) = CURDATE()
");

$today_orders = mysqli_fetch_assoc($today_orders_result)['total'];


/* MONEY RECEIVED TODAY */

$today_sales_result = mysqli_query($conn, "
SELECT COALESCE(SUM(total_amount), 0) AS total
FROM orders
WHERE DATE(order_date) = CURDATE()
AND payment_status = 'Paid'
");

$today_sales = mysqli_fetch_assoc($today_sales_result)['total'];


/* ALL ORDERS */

$total_orders_result = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM orders
");

$total_orders = mysqli_fetch_assoc($total_orders_result)['total'];


/* ALL MONEY RECEIVED */

$total_sales_result = mysqli_query($conn, "
SELECT COALESCE(SUM(total_amount), 0) AS total
FROM orders
WHERE payment_status = 'Paid'
");

$total_sales = mysqli_fetch_assoc($total_sales_result)['total'];

?>

<!DOCTYPE html>
<html>

<head>

    <title>Sales Summary</title>

    <style>

        body{
            font-family:Arial,sans-serif;
            background:#f5f5f5;
            padding:20px;
        }

        h2{
            color:#8B0000;
        }

        .summary-container{
            display:flex;
            flex-wrap:wrap;
            gap:20px;
            margin-top:30px;
        }

        .summary-card{
            background:white;
            width:220px;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            text-align:center;
        }

        .summary-card h3{
            color:#8B0000;
            margin-bottom:15px;
        }

        .summary-card p{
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

<h2>📊 Sales Summary</h2>

<p>
Overview of orders and money actually received.
</p>


<div class="summary-container">


    <!-- ORDERS TODAY -->

    <div class="summary-card">

        <h3>Orders Today</h3>

        <p>
            <?php echo $today_orders; ?>
        </p>

    </div>


    <!-- RECEIVED TODAY -->

    <div class="summary-card">

        <h3>Received Today</h3>

        <p>
            R<?php echo number_format($today_sales,2); ?>
        </p>

    </div>


    <!-- ALL ORDERS -->

    <div class="summary-card">

        <h3>All Orders</h3>

        <p>
            <?php echo $total_orders; ?>
        </p>

    </div>


    <!-- ALL RECEIVED -->

    <div class="summary-card">

        <h3>All Received</h3>

        <p>
            R<?php echo number_format($total_sales,2); ?>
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




