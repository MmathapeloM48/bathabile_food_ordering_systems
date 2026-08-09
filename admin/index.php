```php
<?php

include "../includes/db_connect.php";


/* ACTIVE ORDERS */

$totalOrders = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM orders
WHERE NOT (
    payment_status = 'Paid'
    AND status = 'Delivered'
)"));


/* TOTAL CUSTOMERS */

$totalCustomers = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM customers"));


/* TOTAL MENU ITEMS */

$totalMenu = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM menu_items"));


/* TOTAL SPECIALS */

$totalSpecials = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM specials"));

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bathabile's Caterers - Admin Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f4f4f4;
}


/* HEADER */

header{
    background:#8B0000;
    color:white;
    text-align:center;
    padding:20px;
}

h1{
    margin:0;
}


/* STATISTICS */

.stats{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
    margin:30px;
}

.stat-card{
    width:200px;
    background:white;
    border-radius:10px;
    padding:20px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.15);
}

.stat-card h2{
    color:#8B0000;
    font-size:40px;
    margin:10px 0;
}

.stat-card h3{
    margin:0;
    color:#333;
}


/* DASHBOARD */

.dashboard{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
    margin:40px;
}

.card{
    background:white;
    width:260px;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
    text-align:center;
}

.card h2{
    color:#8B0000;
}

.card p{
    color:#555;
    line-height:1.5;
}

.card a{
    display:inline-block;
    margin-top:15px;
    padding:12px 20px;
    background:#8B0000;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.card a:hover{
    background:#600000;
}

</style>

</head>

<body>


<!-- HEADER -->

<header>

<h1>Bathabile's Caterers</h1>

<p>Admin Dashboard</p>

</header>



<!-- STATISTICS -->

<div class="stats">


<!-- ACTIVE ORDERS -->

<div class="stat-card">

<h3>📦 Orders</h3>

<h2>

<?php echo $totalOrders['total']; ?>

</h2>

</div>


<!-- CUSTOMERS -->

<div class="stat-card">

<h3>👥 Customers</h3>

<h2>

<?php echo $totalCustomers['total']; ?>

</h2>

</div>


<!-- MENU ITEMS -->

<div class="stat-card">

<h3>🍽️ Menu Items</h3>

<h2>

<?php echo $totalMenu['total']; ?>

</h2>

</div>


<!-- SPECIALS -->

<div class="stat-card">

<h3>⭐ Specials</h3>

<h2>

<?php echo $totalSpecials['total']; ?>

</h2>

</div>


</div>



<!-- ADMIN OPTIONS -->

<div class="dashboard">


<!-- MANAGE ORDERS -->

<div class="card">

<h2>📦 Manage Orders</h2>

<p>

View customer orders, payment information
and update their status.

</p>

<a href="orders.php">

Open Orders

</a>

</div>



<!-- MANAGE SPECIALS -->

<div class="card">

<h2>⭐ Manage Specials</h2>

<p>

View, add, edit and delete special meals.

</p>

<a href="manage_specials.php">

Open Specials

</a>

</div>



<!-- SALES SUMMARY -->

<div class="card">

<h2>📊 Sales Summary</h2>

<p>

View today's sales, orders and overall
sales performance.

</p>

<a href="sales_summary.php">

Open Sales Summary

</a>

</div>



<!-- PAYMENT OVERVIEW -->

<div class="card">

<h2>💰 Payment Overview</h2>

<p>

View paid, pending and awaiting EFT payments.

</p>

<a href="payment_overview.php">

Open Payment Overview

</a>

</div>



<!-- ORDER HISTORY -->

<div class="card">

<h2>📋 Order History</h2>

<p>

View previous completed customer orders.

</p>

<a href="order_history.php">

Open Order History

</a>

</div>


</div>


</body>

</html>
```


