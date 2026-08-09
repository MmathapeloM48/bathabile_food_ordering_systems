<?php

include "../includes/db_connect.php";


$result = mysqli_query($conn, "SELECT * FROM specials");


?>


<!DOCTYPE html>
<html>

<head>

<title>Manage Specials</title>

</head>


<body>


<h2>
Manage Specials
</h2>


<a href="add_special.php">
Add New Special
</a>


<br><br>



<table border="1" cellpadding="10">


<tr>

<th>ID</th>
<th>Name</th>
<th>Description</th>
<th>Price</th>
<th>Actions</th>

</tr>



<?php while($row = mysqli_fetch_assoc($result)) { ?>


<tr>


<td>
<?php echo $row['special_id']; ?>
</td>


<td>
<?php echo $row['title']; ?>
</td>


<td>
<?php echo $row['description']; ?>
</td>


<td>
R<?php echo number_format($row['price'],2); ?>
</td>


<td>


<a href="edit_special.php?id=<?php echo $row['special_id']; ?>">
Edit
</a>


&nbsp; | &nbsp;


<a href="delete_special.php?id=<?php echo $row['special_id']; ?>">
Delete
</a>


</td>


</tr>


<?php } ?>


</table>



</body>

</html>