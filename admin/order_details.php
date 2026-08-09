<?php

include "../includes/db_connect.php";

$order_id = $_GET['id'];

$order = mysqli_query($conn,

"SELECT
orders.order_id,
orders.total_amount,
orders.status,
orders.order_type,
customers.first_name,
customers.last_name,
customers.phone

FROM orders

JOIN customers
ON orders.customer_id = customers.customer_id

WHERE orders.order_id='$order_id'");

$order = mysqli_fetch_assoc($order);

$items = mysqli_query($conn,

"SELECT
menu_items.item_name,
order_items.quantity,
order_items.price

FROM order_items

JOIN menu_items
ON order_items.item_id = menu_items.item_id

WHERE order_items.order_id='$order_id'");

?>

<!DOCTYPE html>

<html>

<head>

<title>Order Details</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
padding:30px;
}

.container{

background:white;

padding:25px;

border-radius:10px;

max-width:700px;

margin:auto;

}

h2{

color:#8B0000;

}

table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}

th,td{

border:1px solid #ddd;

padding:10px;

}

th{

background:#8B0000;

color:white;

}

a{

text-decoration:none;

}

button{

background:#8B0000;

color:white;

padding:10px 20px;

border:none;

cursor:pointer;

}

</style>

</head>

<body>

<div class="container">

<h2>

Order #<?php echo $order['order_id']; ?>

</h2>

<p>

<strong>Customer:</strong>

<?php echo $order['first_name']." ".$order['last_name']; ?>

</p>

<p>

<strong>Phone:</strong>

<?php echo $order['phone']; ?>

</p>

<p>

<strong>Order Type:</strong>

<?php echo $order['order_type']; ?>

</p>

<p>

<strong>Status:</strong>

<?php echo $order['status']; ?>

</p>

<table>

<tr>

<th>Item</th>

<th>Quantity</th>

<th>Price</th>

</tr>

<?php while($item=mysqli_fetch_assoc($items)){ ?>

<tr>

<td><?php echo $item['item_name']; ?></td>

<td><?php echo $item['quantity']; ?></td>

<td>

R<?php echo number_format($item['price'],2); ?>

</td>

</tr>

<?php } ?>

</table>

<h3>

Total:

R<?php echo number_format($order['total_amount'],2); ?>

</h3>

<br>

<a href="orders.php">

<button>

Back to Orders

</button>

</a>

</div>

</body>

</html>