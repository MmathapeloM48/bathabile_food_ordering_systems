<?php

include "../includes/db_connect.php";


$id = $_GET['id'];



$result = mysqli_query($conn,

"SELECT * FROM specials WHERE special_id = $id"

);


$special = mysqli_fetch_assoc($result);



if(isset($_POST['submit'])){


    $title = $_POST['title'];

    $description = $_POST['description'];

    $price = $_POST['price'];

    $image = $_POST['image'];



    mysqli_query($conn,


    "UPDATE specials SET

    title='$title',

    description='$description',

    price='$price',

    image='$image'


    WHERE special_id=$id"


    );



    echo "<script>
    alert('Special updated successfully!');
    window.location='manage_specials.php';
    </script>";

}



?>


<!DOCTYPE html>
<html>

<head>

<title>Edit Special</title>

</head>


<body>


<h2>
Edit Special
</h2>



<form method="POST">


<label>
Special Name
</label>

<br>

<input type="text" name="title" value="<?php echo $special['title']; ?>" required>


<br><br>



<label>
Description
</label>

<br>

<textarea name="description"><?php echo $special['description']; ?></textarea>


<br><br>



<label>
Price
</label>

<br>

<input type="number" step="0.01" name="price" value="<?php echo $special['price']; ?>">


<br><br>



<label>
Image Name
</label>

<br>

<input type="text" name="image" value="<?php echo $special['image']; ?>">


<br><br>



<button type="submit" name="submit">
Update Special
</button>



</form>



</body>

</html>