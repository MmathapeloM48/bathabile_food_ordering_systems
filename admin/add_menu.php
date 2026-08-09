<?php
include("../includes/db_connect.php");

$message = "";

if (isset($_POST['add_menu'])) {

    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $image = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    $upload_folder = "../images/" . $image;

    move_uploaded_file($temp_name, $upload_folder);


    $sql = "INSERT INTO menu_items 
            (item_name, category, description, price, image)
            VALUES 
            ('$item_name', '$category', '$description', '$price', '$image')";


    if (mysqli_query($conn, $sql)) {
        $message = "Menu item added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Add Menu Item</title>
</head>

<body>

<h2>Add New Menu Item</h2>

<p>
<?php echo $message; ?>
</p>


<form method="POST" enctype="multipart/form-data">

<label>Item Name</label><br>
<input type="text" name="item_name" required><br><br>


<label>Description</label><br>
<textarea name="description"></textarea><br><br>


<label>Price</label><br>
<input type="number" name="price" required><br><br>


<label>Category</label><br>

<select name="category" required>

<option value="">Select Category</option>

<option value="On the Grill">
🔥 On the Grill
</option>

<option value="Home Cooked Meals">
🍲 Home Cooked Meals
</option>

</select>

<br><br>


<label>Food Image</label><br>
<input type="file" name="image"><br><br>


<button type="submit" name="add_menu">
Add Menu Item
</button>


</form>


</body>
</html>