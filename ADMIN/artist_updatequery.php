<?php 
include 'config.php'; 
$artist_ID = $_POST["artistID"];
$editartist = $_POST["artist"];
$editdetail = $_POST["details"];
$editpicture = $_FILES["picture"]["name"];
$editpicture_temp = $_FILES["picture"]["tmp_name"];

move_uploaded_file($editpicture_temp, 'music_pic/' . $editpicture);
//  echo $editartist . ' ' .  $editpicture  ; 




$updateQuery = "UPDATE `artist` SET `artist_name` = '$editartist', `artist_pic`  = '$editpicture' ,`description`='$editdetail'
 WHERE `artist_id` = '$artist_ID'";

$validate = mysqli_query($connection, $updateQuery);

if ($validate) {
    header("Location: show_artist.php");
} else {
    echo "Error updating artist: ". mysqli_error($connection);
}


?>