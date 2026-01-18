<?php include 'config.php'; 

$audioId = $_POST['audio_id']; 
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
move_uploaded_file($editmusic_file_temp, 'audios/' . $editmusic_file); 

$update_Music = "UPDATE `audio` SET 
                 `title`='$edittitle',
                 `artistId`='$editartist_id',
                 `albumId`='$editalbum_id',
                 `genreId`='$editgenre_id',
                 `audio_release`='$editrelease_year',
                 `language`='$editlanguage',
                 `thumbnail`='$editthumbnail',
                 `file_path`='$editmusic_file',
                
                 `is_new`='$editis_new',
                 `created_at`='$editcreated_at'
                 WHERE `audio_id` = '$audioId'";

$validate = mysqli_query($connection, $update_Music);

if ($validate) { 
    header("Location: show_audio.php"); 
} else { 
    echo "Error updating product: " . mysqli_error($connection); 
}
?>












