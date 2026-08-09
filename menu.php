<?php

include "includes/db_connect.php";

include "includes/header.php";

?>

<main>

<section class="menu">

<h2>Our Menu</h2>


<?php

$categories = [
    "On the Grills",
    "Home Cooked Meals"
];


foreach($categories as $category) {


$result = mysqli_query($conn, 
"SELECT * FROM menu_items WHERE category='$category'");


?>


<h2 class="category-title">
<?php echo $category; ?>
</h2>


<div class="menu-container">


<?php while($row = mysqli_fetch_assoc($result)) { ?>


<div class="menu-card">


<?php if(!empty($row['image'])) { ?>

<img src="images/<?php echo $row['image']; ?>"
alt="<?php echo $row['item_name']; ?>">

<?php } ?>


<h3>
<?php echo $row['item_name']; ?>
</h3>


<p>
<?php echo $row['description']; ?>
</p>


<h4>
R<?php echo number_format($row['price'],2); ?>
</h4>


<a href="add_to_cart.php?id=<?php echo $row['item_id']; ?>">

<button>
Add to Cart
</button>

</a>


</div>


<?php } ?>


</div>


<?php } ?>


</section>

</main>


<?php

include "includes/footer.php";

?>