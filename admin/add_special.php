<?php

include "../includes/db_connect.php";


if(isset($_POST['submit'])) {


    $title = $_POST['title'];

    $description = $_POST['description'];

    $price = $_POST['price'];

    $image = $_POST['image'];



    $query = "INSERT INTO specials 
    (title, description, price, image)

    VALUES

    ('$title', '$description', '$price', '$image')";



    mysqli_query($conn, $query);


    echo "Special added successfully!";


}


?>


<!DOCTYPE html>
<html>

<head>

<title>Add Special</title>

</head>


<body>


<h2>
Add New Special
</h2>



<form method="POST">


<label>
Special Name:
</label>

<br>

<input type="text" name="title" required>

<br><br>



<label>
Description:
</label>

<br>

<textarea name="description"></textarea>

<br><br>



<label>
Price:
</label>

<br>

<input type="number" name="price" step="0.01">

<br><br>



<label>
Image Name:
</label>

<br>

<input type="text" name="image">

<br><br>



<button type="submit" name="submit">
Add Special
</button>


</form>


</body>

</html>