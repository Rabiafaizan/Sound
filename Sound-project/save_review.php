
<?php
include('config.php');  // Ensure your database connection is correct

// Check if the form is submitted
if (isset($_POST['rating']) && isset($_POST['audio_id'])) {
    // Retrieve form data
    $audio_id = $_POST['audio_id'];
    $rating = $_POST['rating'];

    // Check if audio_id is set correctly
    if (empty($audio_id)) {
        die("Error: audio_id is missing");
    }

    // SQL Query to insert the review
    $sql = "INSERT INTO reviews (audio_id, rating) VALUES ('$audio_id', '$rating')";
    if (mysqli_query($connection, $sql)) {
        echo '<script>
        alert("Review submitted successfully!");
    </script>';
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>
