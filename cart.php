```php
<?php

session_start();

include "includes/header.php";

?>

<main>

<section class="menu">

<h2>Shopping Cart</h2>

<?php

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){

    echo "<p>Your cart is currently empty.</p>";

}
else{

    $grand_total = 0;

    foreach($_SESSION['cart'] as $cart_id => $item){

?>

<div class="menu-card">

<?php if(!empty($item['image'])){ ?>

<img src="images/<?php echo $item['image']; ?>"
     alt="<?php echo $item['item_name']; ?>">

<?php } ?>

<h3>
<?php echo $item['item_name']; ?>
</h3>

<?php if(isset($item['type']) && $item['type'] == 'special'){ ?>

<p>
Special
</p>

<?php } ?>

<p>
Price: R<?php echo number_format($item['price'], 2); ?>
</p>

<p>

<a href="update_cart.php?action=decrease&id=<?php echo urlencode($cart_id); ?>">

<button type="button">-</button>

</a>

<strong style="margin:0 15px;">

<?php echo $item['quantity']; ?>

</strong>

<a href="update_cart.php?action=increase&id=<?php echo urlencode($cart_id); ?>">

<button type="button">+</button>

</a>

</p>

<p>

Subtotal:

R<?php echo number_format(
    $item['price'] * $item['quantity'],
    2
); ?>

</p>

<p>

<a href="update_cart.php?action=remove&id=<?php echo urlencode($cart_id); ?>">

<button type="button" style="background:red;color:white;">

Remove

</button>

</a>

</p>

</div>

<?php

$grand_total += $item['price'] * $item['quantity'];

}

?>

<hr>

<h2>
Total: R<?php echo number_format($grand_total, 2); ?>
</h2>

<br>

<a href="menu.php">

<button type="button">
Continue Shopping
</button>

</a>

&nbsp;

<a href="checkout.php">

<button type="button">
Proceed to Checkout
</button>

</a>

<?php

}

?>

</section>

</main>

<?php

include "includes/footer.php";

?>
```

