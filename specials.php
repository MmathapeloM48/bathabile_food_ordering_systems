```php
<?php

include "includes/db_connect.php";

$result = mysqli_query($conn, "SELECT * FROM specials");

include "includes/header.php";

?>

<main>

<section class="menu">

<h2>Our Specials</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="menu-card">

<?php if(!empty($row['image'])) { ?>

<img src="images/<?php echo $row['image']; ?>"
     alt="<?php echo $row['title']; ?>">

<?php } ?>

<h3>
<?php echo $row['title']; ?>
</h3>

<p>
<?php echo $row['description']; ?>
</p>

<h4>
R<?php echo number_format($row['price'], 2); ?>
</h4>

<a href="add_to_cart.php?id=<?php echo $row['special_id']; ?>&type=special">

<button>
Add to Cart
</button>

</a>

</div>

<?php } ?>

</section>

</main>

<?php

include "includes/footer.php";

?>
```
