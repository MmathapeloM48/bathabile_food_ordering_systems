```php
<?php

session_start();

include "includes/db_connect.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 'menu';

if($id <= 0){
    header("Location: menu.php");
    exit();
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = array();
}


/* NORMAL MENU ITEM */

if($type == 'menu'){

    $result = mysqli_query(
        $conn,
        "SELECT * FROM menu_items WHERE item_id = $id"
    );

    $item = mysqli_fetch_assoc($result);

    if(!$item){
        header("Location: menu.php");
        exit();
    }

    $cart_id = "menu_" . $id;

    if(isset($_SESSION['cart'][$cart_id])){

        $_SESSION['cart'][$cart_id]['quantity']++;

    }
    else{

        $_SESSION['cart'][$cart_id] = array(
            "item_id" => $item['item_id'],
            "item_name" => $item['item_name'],
            "price" => $item['price'],
            "image" => $item['image'],
            "quantity" => 1,
            "type" => "menu"
        );

    }

}


/* SPECIAL */

if($type == 'special'){

    $result = mysqli_query(
        $conn,
        "SELECT * FROM specials WHERE special_id = $id"
    );

    $item = mysqli_fetch_assoc($result);

    if(!$item){
        header("Location: specials.php");
        exit();
    }

    $cart_id = "special_" . $id;

    if(isset($_SESSION['cart'][$cart_id])){

        $_SESSION['cart'][$cart_id]['quantity']++;

    }
    else{

        $_SESSION['cart'][$cart_id] = array(
            "item_id" => $item['special_id'],
            "item_name" => $item['title'],
            "price" => $item['price'],
            "image" => $item['image'],
            "quantity" => 1,
            "type" => "special"
        );

    }

}

header("Location: cart.php");
exit();

?>
```
