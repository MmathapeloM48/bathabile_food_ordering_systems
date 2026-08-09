<?php

include "../includes/db_connect.php";


if(isset($_POST['update'])){


    $order_id = $_POST['order_id'];
    $status = $_POST['status'];


    $sql = "UPDATE orders 
            SET status='$status'
            WHERE order_id='$order_id'";


    mysqli_query($conn, $sql);


}


header("Location: index.php");

?>