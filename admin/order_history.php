```php id="f6j3rw"
<?php

include "../includes/db_connect.php";


/* GET COMPLETED / OLDER ORDERS */

$result = mysqli_query($conn, "
SELECT
    orders.order_id,
    customers.first_name,
    customers.last_name,
    customers.phone,
    orders.order_date,
    orders.total_amount,
    orders.order_type,
    orders.payment_method,
    orders.payment_status,
    orders.status
FROM orders
JOIN customers
ON orders.customer_id = customers.customer_id
WHERE orders.status = 'Delivered'
ORDER BY orders.order_date DESC
");

?>

<!DOCTYPE html>
<html>

<head>

    <title>Order History</title>

    <style>

        body{
            font-family:Arial,sans-serif;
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

        th,
        td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        th{
            background:#8B0000;
            color:white;
        }

        tr:nth-child(even){
            background:#f9f9f9;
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


<h2>📋 Order History</h2>

<p>
Previous completed orders.
</p>


<table>


<tr>

    <th>Order ID</th>

    <th>Customer</th>

    <th>Phone</th>

    <th>Date</th>

    <th>Order Type</th>

    <th>Total</th>

    <th>Payment Method</th>

    <th>Payment Status</th>

    <th>Order Status</th>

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

<?php echo date(
    "d M Y, H:i",
    strtotime($row['order_date'])
); ?>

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


<td>

<?php echo $row['payment_method']; ?>

</td>


<td>

<?php echo $row['payment_status']; ?>

</td>


<td>

<?php echo $row['status']; ?>

</td>


</tr>


<?php

    }

}
else{

?>


<tr>

<td colspan="9">

No completed orders yet.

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
