<?php
session_start();
error_reporting(0);
include 'config.php';

if (isset($_POST["submit"])) {
    $title = $_POST['musictitle'];
    $artist_id = $_POST['artistId'];
    $album_id = $_POST['albumID'];
    $genre_id = $_POST['genreID'];
    $release_year = $_POST['musicrelease'];
    $language = $_POST['Language'];
    $is_new = $_POST['is_new'];
    $created_at = $_POST['created_at'];

    // File uploads
    $error = array();

    // Thumbnail validation
    $thumbnail_size = $_FILES["thumbnail"]["size"];
    $thumbnail_type = $_FILES["thumbnail"]["type"];
    $thumbnail = $_FILES["thumbnail"]["name"];
    $thumbnail_temp = $_FILES["thumbnail"]["tmp_name"];
    $thumbnail_ext = strtolower(end(explode('.', $_FILES["thumbnail"]["name"])));

    // Music file validation
    $music_file_size = $_FILES["file_path"]["size"];
    $music_file_type = $_FILES["file_path"]["type"];
    $music_file = $_FILES["file_path"]["name"];
    $music_file_temp = $_FILES["file_path"]["tmp_name"];
    $music_file_ext = strtolower(end(explode('.', $_FILES["file_path"]["name"])));

    $allowed_image_extensions = array("jpeg", "jpg", "png");
    $allowed_music_extensions = array("mp3", "mp4");

    // Validate thumbnail
    if (!in_array($thumbnail_ext, $allowed_image_extensions)) {
        $error[] = "This File Extension is not allowed for the thumbnail, please choose a png, jpg, jpeg";
    }
    if ($thumbnail_size > 2097152) {
        $error[] = "Thumbnail file size should be 2 MB or less";
    }

    // Validate music file
    if (!in_array($music_file_ext, $allowed_music_extensions)) {
        $error[] = "<script>alert('This file extension is not allowed for the thumbnail, please choose a png, jpg, or jpeg.');</script>";
    }
    if ($music_file_size > 10485760) {
        $error[] = "<script>alert('Picture file size should be 2 MB or less')</script>";
    }

    if (empty($error)) {
        move_uploaded_file($thumbnail_temp, 'music_pic/' . $thumbnail);
        move_uploaded_file($music_file_temp, 'audios/' . $music_file);

        // echo $title, $artist_id, $album_id, $genre_id, $release_year, $language, $thumbnail, $music_file, $is_new, $created_at;

        $insert_query = "INSERT INTO `audio`(`title`, `artistId`, `albumId`,
       `genreId`, `audio_release`, `language`, `thumbnail`, `file_path`, `is_new`, `created_at`)
          VALUES ('$title', '$artist_id', '$album_id', '$genre_id', '$release_year', 
         '$language', '$thumbnail', '$music_file', '$is_new', '$created_at')";


        $validate = mysqli_query($connection, $insert_query);
        if ($validate) {
            echo '<script>
            alert("Music added successfully!");
        </script>';
            // echo "Music added successfully!";
            header("Location: show_audio.php");
            exit();
        } else {
            echo "<script>alert('Error adding Music:') </script>" . mysqli_error($connection);

            // echo "Error adding Music: " . mysqli_error($connection);
        }
    } else {
        print_r($error);
    }
}
?>







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Sound</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar  navbar-dark">
                <a href="index.html" class="navbar-brand mx-4 mb-3">
                    <h3 class="songhd"><ion-icon style="font-size: 19px;" name="musical-note-outline"></ion-icon>Sound</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="../Sound-project/img/admin.jpeg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <?php if (isset($_SESSION['admin_name'])): ?>
                            <!-- Show the admin or user name when logged in -->
                            <h6 class="mb-0 profile">
                                <?php echo $_SESSION['admin_name']; ?>
                            </h6>

                        <?php else: ?>
                            <!-- Hide profile when not logged in -->
                            <h6 class="mb-0 profile">Guest</h6>
                            <span class="login">Please log in</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="navbar-nav w-100">
                    <a href="index.php" class="nav-item nav-link active"><i class=" me-2"><ion-icon name="pie-chart-outline"></ion-icon></i>
                        Dashboard</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class=" me-2"><ion-icon name="apps-outline"></ion-icon></i>Genre</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="genre.php" class="dropdown-item">Add Genre</a>
                            <a href="show_genre_category.php" class="dropdown-item">Genre List</a>


                        </div>
                    </div>

                    <!-- ARTIST AND ALBUMS -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class=" me-2"><ion-icon name="person-add-outline"></ion-icon></i>Artist</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="Artist.php" class="dropdown-item">Add Artist</a>
                            <a href="show_artist.php" class="dropdown-item">Artist List</a>
                        </div>
                    </div>
                    <!-- Album -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class=" me-2"><ion-icon name="folder-outline"></ion-icon></i>Album</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="album.php" class="dropdown-item">Add Albums</a>
                            <a href="show_album.php" class="dropdown-item">Albums List</a>
                        </div>
                    </div>

                    <!-- Audio-->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class=" me-2"><ion-icon name="musical-note-outline"></ion-icon></i>Audio</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="audio.php" class="dropdown-item">Add Audio</a>
                            <a href="show_audio.php" class="dropdown-item">Audio List</a>

                        </div>
                    </div>

                    <!-- Video-->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class=" me-2"><ion-icon name="videocam-outline"></ion-icon></i></i>Video</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="video.php" class="dropdown-item">Add Video</a>
                            <a href="show_video.php" class="dropdown-item">Video List</a>

                        </div>
                    </div>
                    <!--  -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class=" me-2"><ion-icon name="people-outline"></ion-icon></i>Users</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="users.php" class="dropdown-item">Register Users</a>


                        </div>
                    </div>

                    <!-- Rating -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class=" me-2"><ion-icon name="star-half-outline"></ion-icon></i>Review</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="review.php" class="dropdown-item">Review List</a>


                        </div>
                    </div>
                    <!-- COntact  -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class=" me-2"><ion-icon name="call-outline"></ion-icon></i>Contact</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="show_contact.php" class="dropdown-item">Contact List</a>


                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="mb-0"><i><ion-icon style="margin-top: 10px;" name="musical-notes-outline"></ion-icon></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>

                <div class="navbar-nav align-items-center ms-auto">
                    <!-- Dropdown for admin profile -->
                    <div class="nav-item dropdown">
                        <?php if (isset($_SESSION['admin_name'])): ?>
                            <!-- Admin logged in -->
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <img class="rounded-circle me-lg-2" src="../Sound-project/img/admin.jpeg" alt="Admin" style="width: 40px; height: 40px;">
                                <span class="d-none d-lg-inline-flex profile"><?php echo $_SESSION['admin_name']; ?></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                                <a href="logout.php" class="dropdown-item">Logout</a>
                            </div>
                        <?php else: ?>
                            <!-- Not logged in, redirect to login page -->
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <img class="rounded-circle me-lg-2" src="../Sound-project/img/admin.jpeg" alt="Guest" style="width: 40px; height: 40px;">
                                <span class="d-none d-lg-inline-flex profile">Guest</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                                <a href="../Sound-project/login.php" class="dropdown-item">Sign in</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

            <!-- AUDIO Start -->
            <div class="container-fluid position-relative d-flex p-0">
                <div class="container-fluid">
                    <div class="row h-100 align-items-center justify-content-center">
                        <div class="col-lg-6">

                            <div class="bg-secondary rounded p-4 mt-2 mb-2">
                                <form action="" method="POST" enctype="multipart/form-data">
                                    <h1 class="text-center mb-4 music">Add Audio</h1>


                                    <div class="mb-3">
                                        <label for="" class="lable1">Music_Title</label>
                                        <input type="text" class="form-control" name="musictitle">

                                    </div>
                                    <!-- ARTIST -->
                                    <div class="mb-3">
                                        <label for="" class="lable1">Artist</label>
                                        <select name="artistId" class="form-select" required>
                                            <option value="" selected disabled>Select Artist</option>
                                            <?php

                                            $select_query = "SELECT * FROM `artist`";
                                            $val = mysqli_query($connection, $select_query);
                                            if (mysqli_num_rows($val) > 0) {
                                                while ($row = mysqli_fetch_assoc($val)) {

                                            ?>
                                                    <option value="<?php echo $row["artist_id"]; ?>"><?php echo $row["artist_name"]; ?></option>
                                            <?php
                                                }
                                            }
                                            ?>

                                        </select>

                                    </div>
                                    <!-- ALBUM -->

                                    <div class="mb-3">
                                        <label for="" class="lable1">Album </label>
                                        <select name="albumID" class="form-select" required>
                                            <option value="" selected disabled>Select Album</option>
                                            <?php

                                            $select_query = "SELECT * FROM `albums`";
                                            $val = mysqli_query($connection, $select_query);
                                            if (mysqli_num_rows($val) > 0) {
                                                while ($row = mysqli_fetch_assoc($val)) {

                                            ?>
                                                    <option value="<?php echo $row["album_id"]; ?>"><?php echo $row["album_name"]; ?></option>
                                            <?php
                                                }
                                            }
                                            ?>

                                        </select>

                                    </div>

                                    <!-- genre -->

                                    <div class="mb-3">
                                        <label for="" class="lable1">Genre</label>
                                        <select name="genreID" class="form-select" required>
                                            <option value="" selected disabled>Select Genre</option>
                                            <?php

                                            $select_query = "SELECT * FROM `genre`";
                                            $val = mysqli_query($connection, $select_query);
                                            if (mysqli_num_rows($val) > 0) {
                                                while ($row = mysqli_fetch_assoc($val)) {

                                            ?>
                                                    <option value="<?php echo $row["id"]; ?>"><?php echo $row["genre_name"]; ?></option>
                                            <?php
                                                }
                                            }
                                            ?>

                                        </select>

                                    </div>


                                    <div class="mb-3">
                                        <label for="" class="lable1"> Music Release</label>
                                        <input type="number" class="form-control" name="musicrelease">
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="lable1">Language</label>
                                        <input type="text" class="form-control" name="Language">
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="lable1">Thumbnail</label>
                                        <input type="file" name="thumbnail" class="form-control" accept="image/*" required>
                                    </div>


                                    <div class="mb-3">
                                        <label for="file_path" class="form-label lable1">Music File</label>
                                        <input type="file" name="file_path" id="file_path" class="form-control" accept="audio/*" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="lable1">Is New?</label>
                                        <select name="is_new" class="form-select">
                                            <option value="0">No</option>
                                            <option value="1">Yes</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="" class="lable1">Created At</label>
                                        <input type="date" class="form-control" name="created_at" placeholder="Select creation date">
                                    </div>






                                    <button type="submit" class="btn btn-primary" name="submit">Add Music</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>







            <!-- Footer Start -->
            <div class="container-fluid pt-4">
                <div class="bg-secondary rounded-top p-4">
                    <div class="row">
                        <div class="col-lg-12 text-center footer">
                            &copy; All rights reserved | Offical Music Website <img style="position: relative; top: -2px;" src="img/footer-icon.png" alt="">
                        </div>

                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>