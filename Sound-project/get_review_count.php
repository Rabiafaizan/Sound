<?php
include('config.php');

if (isset($_POST['audio_id'])) {
    $audio_id = $_POST['audio_id'];
    $count_sql = "SELECT COUNT(*) FROM reviews WHERE audio_id = '$audio_id'";
    $result = mysqli_query($connection, $count_sql);
    $row = mysqli_fetch_assoc($result);
    echo $row['COUNT(*)'];
}
?>
