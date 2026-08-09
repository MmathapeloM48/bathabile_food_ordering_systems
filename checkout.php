```php
<?php

session_start();

include "includes/header.php";

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){

    header("Location: cart.php");
    exit();

}

?>

<main>

<section class="menu">

<h2>Checkout</h2>

<form action="place_order.php" method="POST">

<label>Full Name</label><br>

<input type="text" name="name" required>

<br><br>

<label>Phone Number</label><br>

<input type="text" name="phone" required>

<br><br>

<label>Email</label><br>

<input type="email" name="email">

<br><br>

<label>Order Type</label><br>

<select name="order_type" required>

<option value="Collection">Collection</option>

<option value="Delivery">Delivery</option>

</select>

<br><br>

<label>Delivery Address</label><br>

<textarea name="address"></textarea>

<br><br>

<h3>Payment Method</h3>

<label>

<input type="radio"
       name="payment_method"
       value="EFT Before Delivery"
       required>

EFT Payment

</label>

<br><br>

<label>

<input type="radio"
       name="payment_method"
       value="Cash on Delivery">

Cash on Collection or Delivery

</label>

<br><br>

<label>

<input type="radio"
       name="payment_method"
       value="EFT on Delivery">

EFT on Collection or Delivery

</label>

<br><br>

<h3>Your Order</h3>

<?php

$total = 0;

foreach($_SESSION['cart'] as $item){

    $subtotal = $item['price'] * $item['quantity'];

    $total += $subtotal;

?>

<p>

<?php echo $item['item_name']; ?>

x <?php echo $item['quantity']; ?>

-

R<?php echo number_format($subtotal,2); ?>

</p>

<?php

}

?>

<hr>

<h3>

Total:

R<?php echo number_format($total,2); ?>

</h3>

<br>

<button type="submit">

Place Order

</button>

</form>

</section>

</main>

<?php

include "includes/footer.php";

?>
```

