<?php

include "../includes/db_connect.php";


$id = $_GET['id'];


mysqli_query($conn, 
"DELETE FROM specials WHERE special_id = $id"
);


echo "<script>
alert('Special deleted successfully!');
window.location='manage_specials.php';
</script>";

?>