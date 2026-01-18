<?php
session_start();
include 'config.php';
// Check if 'album_id' is present in the URL
if (isset($_GET['album_id'])) {
  $album_id = $_GET['album_id'];

  // Fetch album information
  $albumQuery = "SELECT album_name FROM albums WHERE album_id = '$album_id'";
  $albumResult = mysqli_query($connection, $albumQuery);
  $album = mysqli_fetch_assoc($albumResult);
  // Fetch album thumbnail
  $thumbnailQuery = "SELECT thumbnail, video_title FROM video WHERE albumId = '$album_id' LIMIT 1";
  $thumbnailResult = mysqli_query($connection, $thumbnailQuery);
  $thumbnail = mysqli_fetch_assoc($thumbnailResult);

  // Fetch songs associated with this album
  $songQuery = "SELECT video.video_title, video.file_path, video.thumbnail, artist.artist_name 
                FROM video 
                JOIN artist ON video.artistId = artist.artist_id 
                WHERE video.albumId = '$album_id'";
  $songResult = mysqli_query($connection, $songQuery);
}

?>

<!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
  <!-- Mobile Specific Meta -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Favicon-->
  <link rel="shortcut icon" href="img/fav-icon.png" />

  <!-- Meta Description -->
  <meta name="description" content="" />
  <!-- Meta Keyword -->
  <meta name="keywords" content="" />
  <!-- meta character set -->
  <meta charset="UTF-8" />
  <!-- Site Title -->
  <title>SOUND</title>

  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
  <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css" />
  <link rel="stylesheet" href="fonts/icomoon/style.css" />
  <!-- CSS -->
  <link rel="stylesheet" href="css/bootstrap.css" />
  <link rel="stylesheet" href="css/main.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

 
</head>

<body>
    <!-- Preloader -->
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
  <!-- Start Banner Area -->
  <div class="site-mobile-menu site-navbar-target">
    <div class="site-mobile-menu-header">
      <div class="site-mobile-menu-close">
        <span class="icofont-close js-menu-toggle"></span>
      </div>
    </div>
    <div class="site-mobile-menu-body"></div>
  </div>
  <nav class="site-nav">
    <div class="container">
      <div class="menu-bg-wrap">
        <div class="site-navigation">
          <a href="index.php" class="m-0 float-start"><img class="logo" src="img/logo.png" alt="logo"></a>
          <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
            <li><a  href="index.php">Home</a></li>
            <li>
              <a href="music.php">Music</a>
            </li>
            <li>
              <a href="video.php">Videos</a>
            </li>
            <li><a href="contact.php">Contact</a></li>
            <!-- DROP DOWN -->
            <li class="has-children">
            <?php if (isset($_SESSION['user_name'])): ?>
                <a href="" class="nav-link">
                  <span class=" d-lg-inline-flex profile"><?php echo $_SESSION['user_name']; ?> </span>

                </a>
                <ul class="dropdown">
                  <li><a href="logout.php">Logout</a></li>
                </ul>
              <?php else: ?>
                <a href="" class="nav-link">
                  <span class="d-lg-inline-flex profile">guest</span>
                </a>
                <ul class="dropdown">
                  <li><a href="login.php">Signin</a></li>
                  <li><a href="register.php">Signup</a></li>
                </ul>
              <?php endif; ?>
            </li>
          </ul>
          <a href="#"
            class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none"
            data-toggle="collapse" data-target="#main-navbar">
            <span></span>
          </a>
        </div>
      </div>
    </div>
  </nav>
  <section class="banner-area relative" id="home" style="  background: url(img/album-video.jpg) no-repeat center center/cover;
  object-fit: cover !important;">
    <div class="container">
      <div class="row fullscreen align-items-center justify-content-center" style="height: 735px">
        <div class="col-lg-10">
          <div class="banner-content text-center">
            <h1 class="text-uppercase">Drift</h1>
            <p class="text-uppercase mx-auto">Drift away with every melody</p>
          </div>
        </div>
      </div>
    </div>
  </section>


  <div class="one-music-songs-area mb-70 mt-4">
    <div class="container">
      <h1 class="text-center albumhd mt-5 mb-5"><?php echo $album['album_name']; ?> Album</h1>

      <div class="text-center">
    <img class="img-fluid" style="max-height: 200px;" src="../ADMIN/music_pic/<?php echo $thumbnail['thumbnail']; ?>" alt="<?php echo $thumbnail['video_title']; ?>">
</div>

      <div class="row">
        <?php while ($song = mysqli_fetch_assoc($songResult)) { ?>
          <!-- Single Song Area -->
          <div class="col-md-6 col-lg-6 mb-4 mt-5">
            <div class="video-card">
              <video controls>
                <source src="../ADMIN/video/<?php echo $song['file_path']; ?>" type="video/mp4">
                  Your browser does not support the video tag.
              </video>
              <div class="overlay">
                <div class="artist-name  text-white"><?php echo $song['artist_name']; ?></div>
                <div class="title text-white"><?php echo $song['video_title']; ?></div>
              </div>
            </div>
          </div>
         
        <?php } ?>

      </div>
    </div>
  </div>



 <!-- Foooter Section -->

 <footer class="footer-07 pt-4 pb-3">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-md-12 text-center">
						<h2 class="footer-heading"><a href="index.php" class="logo">Sound.com</a></h2>
						<p class="menu">
							<a href="index.php">Home</a>
							<a href="music.php">Music</a>
							<a href="video.php">Video</a>
							<a href="contact.php">Contact</a>
						</p>
						<ul class="ftco-footer-social p-0">
              <li class="ftco-animate"><a href="https://www.twitter.com/" target="_blank" data-toggle="tooltip" data-placement="top" title="Twitter"><span><ion-icon name="logo-twitter"></ion-icon></span></a></li>
              <li class="ftco-animate"><a href="https://www.facebook.com/" target="_blank" data-toggle="tooltip" data-placement="top" title="Facebook"><span><ion-icon name="logo-facebook"></ion-icon></span></a></li>
              <li class="ftco-animate"><a href="https://www.instagram.com/" target="_blank" data-toggle="tooltip" data-placement="top" title="Instagram"><span><ion-icon name="logo-instagram"></ion-icon></span></a></li>
              <li class="ftco-animate"><a href="https://www.youtube.com/" target="_blank" data-toggle="tooltip" data-placement="top" title="Youtube"><span><ion-icon name="logo-youtube"></ion-icon></span></a></li>
            </ul>
					</div>
				</div>
				<div class="row mt-5">
					<div class="col-md-12 text-center">
						<p class="copyright">
					  Copyright &copy;<script>document.write(new Date().getFullYear());</script>
             All rights reserved | Offical Music Website <a href="index.php">SOUND.COM</a> </p>
					</div>
				</div>
			</div>
		</footer>











  <!-- Footer -->
  <script src="js/navbar.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>
</body>

</html>