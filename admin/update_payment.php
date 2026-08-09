```php
<?php

include "../includes/db_connect.php";

if(isset($_POST['update_payment'])){

    $order_id = $_POST['order_id'];

    $payment_status = $_POST['payment_status'];

    mysqli_query(
        $conn,
        "UPDATE orders
         SET payment_status = '$payment_status'
         WHERE order_id = '$order_id'"
    );

}

header("Location: orders.php");

exit();

?>
```
