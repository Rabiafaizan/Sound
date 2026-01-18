<?php include 'config.php'; 

$videoId = $_POST['video_id']; 
$edittitle = $_POST['musictitle']; 
$editartist_id = $_POST['artistId']; 
$editalbum_id = $_POST['albumID']; 
$editgenre_id = $_POST['genreID']; 
$editrelease_year = $_POST['musicrelease']; 
$editlanguage = $_POST['Language']; 
$editis_new = $_POST['is_new']; 
$editcreated_at = $_POST['created_at']; 
$editthumbnail = $_FILES["thumbnail"]["name"]; 
$editthumbnail_temp = $_FILES["thumbnail"]["tmp_name"]; 
$editmusic_file = $_FILES["file_path"]["name"]; 
$editmusic_file_temp = $_FILES["file_path"]["tmp_name"]; 

move_uploaded_file($editthumbnail_temp, 'music_pic/' . $editthumbnail); 
move_uploaded_file($editmusic_file_temp, 'video/' . $editmusic_file); 

$update_Music = "UPDATE `video` SET 
                 `video_title`='$edittitle',
                 `artistId`='$editartist_id',
                 `albumId`='$editalbum_id',
                 `genreId`='$editgenre_id',
                 `video_release`='$editrelease_year',
                 `language`='$editlanguage',
                 `thumbnail`='$editthumbnail',
                 `file_path`='$editmusic_file',
                
                 `is_new`='$editis_new',
                 `created_at`='$editcreated_at'
                 WHERE `video_id` = '$videoId'";

$validate = mysqli_query($connection, $update_Music);

if ($validate) { 
    echo "<script>alert('Video Added!');</script>";
    header("Location: show_video.php"); 
} else { 
    echo "Error updating product: " . mysqli_error($connection); 
}
?>












