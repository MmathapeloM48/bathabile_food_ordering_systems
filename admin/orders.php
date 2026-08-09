```php
<?php

include "../includes/db_connect.php";


/*
SHOW ONLY ACTIVE ORDERS

An order disappears from this page when:

Payment Status = Paid
AND
Order Status = Delivered
*/

$result = mysqli_query($conn, "
SELECT 
    orders.order_id,
    customers.first_name,
    customers.last_name,
    customers.phone,
    orders.total_amount,
    orders.order_type,
    orders.status,
    orders.payment_method,
    orders.payment_status
FROM orders
JOIN customers 
ON orders.customer_id = customers.customer_id

WHERE NOT (
    orders.payment_status = 'Paid'
    AND
    orders.status = 'Delivered'
)

ORDER BY orders.order_id DESC
");

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Orders</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            padding:20px;
        }

        h2{
            color:#8B0000;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th,td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        th{
            background:#8B0000;
            color:white;
        }

        select{
            padding:5px;
        }

        button{
            background:#8B0000;
            color:white;
            border:none;
            padding:8px 15px;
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

<h2>Manage Orders</h2>

<p>
Active customer orders and payments.
</p>

<table>

<tr>

    <th>Order ID</th>

    <th>Customer</th>

    <th>Phone</th>

    <th>Order Type</th>

    <th>Total</th>

    <th>Payment Method</th>

    <th>Payment Status</th>

    <th>Order Status</th>

    <th>Update</th>

    <th>View</th>

</tr>


<?php

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){

?>

<tr>


<td>

<?php echo $row['order_id']; ?>

</td>


<td>

<?php

echo $row['first_name']." ".$row['last_name'];

?>

</td>


<td>

<?php echo $row['phone']; ?>

</td>


<td>

<?php echo $row['order_type']; ?>

</td>


<td>

R<?php echo number_format(
    $row['total_amount'],
    2
); ?>

</td>


<!-- PAYMENT METHOD -->

<td>

<?php echo $row['payment_method']; ?>

</td>


<!-- PAYMENT STATUS -->

<td>

<form action="update_payment.php" method="POST">

<input
type="hidden"
name="order_id"
value="<?php echo $row['order_id']; ?>"
>


<select name="payment_status">


<option value="Pending"

<?php

if($row['payment_status']=="Pending")
echo "selected";

?>>

Pending

</option>


<option value="Awaiting Payment"

<?php

if($row['payment_status']=="Awaiting Payment")
echo "selected";

?>>

Awaiting Payment

</option>


<option value="Paid"

<?php

if($row['payment_status']=="Paid")
echo "selected";

?>>

Paid

</option>


</select>


<br><br>


<button
type="submit"
name="update_payment">

Update Payment

</button>

</form>

</td>


<!-- ORDER STATUS -->

<td>

<form action="update_order.php" method="POST">

<input
type="hidden"
name="order_id"
value="<?php echo $row['order_id']; ?>"
>


<select name="status">


<option value="Pending"

<?php

if($row['status']=="Pending")
echo "selected";

?>>

Pending

</option>


<option value="Preparing"

<?php

if($row['status']=="Preparing")
echo "selected";

?>>

Preparing

</option>


<option value="Ready"

<?php

if($row['status']=="Ready")
echo "selected";

?>>

Ready

</option>


<option value="Delivered"

<?php

if($row['status']=="Delivered")
echo "selected";

?>>

Delivered

</option>


</select>


<br><br>


<button
type="submit"
name="update">

Update

</button>

</form>

</td>


<!-- VIEW -->

<td>

<a href="order_details.php?id=<?php echo $row['order_id']; ?>">

<button>

View

</button>

</a>

</td>


</tr>


<?php

    }

}
else{

?>


<tr>

<td colspan="10">

No active orders.

</td>

</tr>


<?php

}

?>


</table>


<br>


<a href="index.php">

<button>

← Back to Dashboard

</button>

</a>


</body>

</html>
```


