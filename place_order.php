```php id="7p9x2m"
<?php

session_start();

include "includes/db_connect.php";

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){

    header("Location: cart.php");
    exit();

}

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$order_type = $_POST['order_type'];
$address = $_POST['address'];
$payment_method = $_POST['payment_method'];


/* PAYMENT STATUS */

if($payment_method == "EFT Before Delivery"){

    $payment_status = "Awaiting Payment";

}
else{

    $payment_status = "Pending";

}


/* CUSTOMER NAME */

$names = explode(" ", $name);

$first_name = $names[0];
$last_name = "";

if(isset($names[1])){

    $last_name = $names[1];

}


/* SAVE CUSTOMER */

mysqli_query($conn,

"INSERT INTO customers
(first_name,last_name,phone,email,address)

VALUES

('$first_name',
'$last_name',
'$phone',
'$email',
'$address')"

);

$customer_id = mysqli_insert_id($conn);


/* CALCULATE TOTAL */

$total = 0;

foreach($_SESSION['cart'] as $item){

    $total += $item['price'] * $item['quantity'];

}


/* SAVE ORDER */

mysqli_query($conn,

"INSERT INTO orders
(customer_id,status,total_amount,order_type,payment_method,payment_status)

VALUES

('$customer_id',
'Pending',
'$total',
'$order_type',
'$payment_method',
'$payment_status')"

);

$order_id = mysqli_insert_id($conn);


/* SAVE ORDER ITEMS */

foreach($_SESSION['cart'] as $item){

    $item_type = isset($item['type'])
        ? $item['type']
        : 'menu';

    mysqli_query($conn,

    "INSERT INTO order_items
    (order_id,item_id,item_type,quantity,price)

    VALUES

    ('$order_id',
    '{$item['item_id']}',
    '$item_type',
    '{$item['quantity']}',
    '{$item['price']}')"

    );

}


/* SAVE LAST ORDER FOR RECEIPT */

$_SESSION['last_order'] = array(

    "order_id" => $order_id,
    "name" => $name,
    "phone" => $phone,
    "email" => $email,
    "order_type" => $order_type,
    "address" => $address,
    "payment_method" => $payment_method,
    "payment_status" => $payment_status,
    "total" => $total,
    "items" => $_SESSION['cart']

);


/* CLEAR CART */

unset($_SESSION['cart']);


/* GO TO CONFIRMATION */

header("Location: order_confirmation.php");

exit();

?>
```

