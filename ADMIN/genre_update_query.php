<?php 
include 'config.php'; 
$genre_ID = $_POST["genreID"];
$idmusiccategory = $_POST["genre"];

// UPDATE `genre` SET `id`='[value-1]',`genre_name`='[value-2]' WHERE 1

$updateQuery = "UPDATE `genre` SET `genre_name`='$idmusiccategory'
 WHERE id = '$genre_ID'";


$validate = mysqli_query($connection, $updateQuery);

if ($validate) {
    header("Location: show_genre_category.php");
} else {
    echo "Error updating artist: ". mysqli_error($connection);
}


?>