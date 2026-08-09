```php id="m3b8f2"
<?php

session_start();

if(isset($_GET['action']) && isset($_GET['id'])){

    $cart_id = $_GET['id'];
    $action = $_GET['action'];

    if(isset($_SESSION['cart'][$cart_id])){

        if($action == "increase"){

            $_SESSION['cart'][$cart_id]['quantity']++;

        }

        elseif($action == "decrease"){

            $_SESSION['cart'][$cart_id]['quantity']--;

            if($_SESSION['cart'][$cart_id]['quantity'] <= 0){

                unset($_SESSION['cart'][$cart_id]);

            }

        }

        elseif($action == "remove"){

            unset($_SESSION['cart'][$cart_id]);

        }

    }

}

header("Location: cart.php");
exit();

?>
```

