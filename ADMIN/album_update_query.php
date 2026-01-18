<?php 
include 'config.php'; 
$album_ID = $_POST["albumID"];
$editartist_id = mysqli_real_escape_string($connection, $_POST["artistId"]);
$editalbum_name = mysqli_real_escape_string($connection, $_POST["album_name"]);
$editrelease_year = mysqli_real_escape_string($connection, $_POST["release_year"]);



$updateQuery = "UPDATE `albums` SET `artistid`='$editartist_id',`album_name`='$editalbum_name',`album_release`='$editrelease_year'
 WHERE album_id = '$album_ID'";


$validate = mysqli_query($connection, $updateQuery);

if ($validate) {
    header("Location: show_album.php");
} else {
    echo "Error updating artist: ". mysqli_error($connection);
}


?>