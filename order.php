<?php

include "includes/db_connect.php";


$id = $_GET['id'];

$type = $_GET['type'] ?? 'menu';



if($type == "special"){


    $result = mysqli_query($conn, 
    "SELECT * FROM specials WHERE special_id = $id");


    $item = mysqli_fetch_assoc($result);


    $item_name = $item['title'];
    $description = $item['description'];
    $price = $item['price'];


    $item_id = 0;


}
else{


    $result = mysqli_query($conn, 
    "SELECT * FROM menu_items WHERE item_id = $id");


    $item = mysqli_fetch_assoc($result);


    $item_name = $item['item_name'];
    $description = $item['description'];
    $price = $item['price'];


    $item_id = $id;


}



if(isset($_POST['submit'])){


    $full_name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $quantity = $_POST['quantity'];
    $order_type = $_POST['order_type'];
    $address = $_POST['address'];



    $names = explode(" ", $full_name);


    $first_name = $names[0];


    $last_name = "";


    if(isset($names[1])){
        $last_name = $names[1];
    }



    mysqli_query($conn,

    "INSERT INTO customers
    (first_name, last_name, phone, email, address)

    VALUES

    ('$first_name',
     '$last_name',
     '$phone',
     '$email',
     '$address')"

    );



    $customer_id = mysqli_insert_id($conn);



    $total_amount = $price * $quantity;



    mysqli_query($conn,

    "INSERT INTO orders
    (customer_id, status, total_amount, order_type)

    VALUES

    ('$customer_id',
     'Pending',
     '$total_amount',
     '$order_type')"

    );



    $order_id = mysqli_insert_id($conn);



    if($type == "menu"){


        mysqli_query($conn,

        "INSERT INTO order_items
        (order_id, item_id, quantity, price)

        VALUES

        ('$order_id',
         '$item_id',
         '$quantity',
         '$price')"

        );


    }



    echo "<script>
    alert('Order placed successfully!');
    window.location='index.php';
    </script>";

}



include "includes/header.php";

?>


<main>

<section class="menu">


<h2>
Place Your Order
</h2>


<div class="menu-card">


<h3>
<?php echo $item_name; ?>
</h3>


<p>
<?php echo $description; ?>
</p>


<h4>
R<?php echo number_format($price,2); ?>
</h4>



<form method="POST">


<label>Full Name</label><br>
<input type="text" name="name" required>

<br><br>


<label>Phone Number</label><br>
<input type="text" name="phone" required>

<br><br>


<label>Email</label><br>
<input type="email" name="email">

<br><br>


<label>Quantity</label><br>
<input type="number" name="quantity" value="1" min="1">

<br><br>


<label>Order Type</label><br>

<select name="order_type">

<option value="Collection">
Collection
</option>

<option value="Delivery">
Delivery
</option>

</select>


<br><br>


<label>Delivery Address</label><br>

<textarea name="address"></textarea>


<br><br>


<button type="submit" name="submit">
Submit Order
</button>


</form>


</div>


</section>


</main>


<?php

include "includes/footer.php";

?>