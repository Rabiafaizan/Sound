<?php
session_start();
include 'config.php';
// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
  header('Location: login.php');
  exit();
}



// Fetch only 5 songs and check if they are new
$songQuery = "SELECT audio.title, audio.thumbnail, audio.file_path, audio.is_new, artist.artist_name, albums.album_name, genre.genre_name 
          FROM audio 
          JOIN artist ON audio.artistId = artist.artist_id 
          JOIN albums ON audio.albumId = albums.album_id 
          JOIN genre ON audio.genreId = genre.id 
          WHERE audio.is_new = 1 
          ORDER BY audio.created_at DESC 
          LIMIT 5";

$songResult = mysqli_query($connection, $songQuery);

// Fetch only 5 videos and check if they are new
$videoQuery = "SELECT video.video_title, video.thumbnail,  video.is_new,  video.file_path, 
artist.artist_name , albums.album_name , genre.genre_name 
          FROM video 
          JOIN artist ON video.artistId = artist.artist_id 
          JOIN albums ON video.albumId = albums.album_id 
          JOIN genre ON video.genreId = genre.id
           WHERE video.is_new = 1 
            ORDER BY video.created_at DESC 
          LIMIT 5";
$videoResult = mysqli_query($connection, $videoQuery);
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

  <link rel="stylesheet" href="fonts/icomoon/style.css" />
  <!-- CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

  <link rel="stylesheet" href="css/main.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    .active {
      color: #296ec8 !important;
    }

    .image-wrapper {
      position: relative;
    }

    .bgcolor {
      background-color: #0b2a52;
      border-radius: 0px;
      color: #fff;
      font-family: "poppins";
      letter-spacing: 1px;
      font-weight: 300;

    }

    .new-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      font-size: 0.8rem;
      padding: 7px 14px;
    }

    .card-body {
      text-align: center;
      padding: 10px !important;
      background-color: rgb(8, 16, 40);
      box-shadow: rgba(1, 5, 17, 0.3) 0px 8px 28px 0px;
    }

    @media (min-width: 992px) {
      .col-lg-2\.4 {
        flex: 0 0 20%;
        max-width: 20%;
      }
    }

    .homehd {
      font-family: "poppins";
      font-size: 20px !important;
      font-weight: 600;
      position: relative;
      color: #ffffff;
      letter-spacing: 2px !important;
      text-transform: uppercase;
      margin-bottom: 20px;
    }

    .see-all-link {
      color: #296ec8;
      /* You can change this to match your theme color */
      text-decoration: none;
      font-weight: 500;
      position: relative;
      margin-bottom: 20px;
      font-size: 18px;
      transition: color 0.3s ease;
    }

    .see-all-link:before {
      position: absolute;
      content: '';
      background: #296ec8;
      width: 20px;
      left: 50%;
      height: 2px;
      bottom: 1px;
    }

    .see-all-link:hover {
      color: #0b2a52;
      text-decoration: none;
    }

    .artistcard {
      position: relative;
      overflow: hidden;
      border-radius: 8px;
      transition: transform 0.3s;
      background-color: rgb(8, 16, 40);
      box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
      border: 1px solid rgb(11, 23, 57);
      border-style: solid;
      border-color: rgb(11, 23, 57);
    }

    .artistcard:hover {
      transform: translateY(-15px) !important;
    }

    .artistcard img {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
    }

    @media (max-width: 500px) {
      .homehd {
        font-size: 16px !important;
      }

      .see-all-link {
        font-size: 15px !important;
      }

      .card-title {
        font-size: 13px;
      }

    }

    @media (max-width: 500px) {
      .banner-area::before {
        height: 700px;
      }

      .logo {
        width: 112px;
        margin-top: 2px;

      }
    }
  </style>
</head>
<style>


</style>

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
            <li><a class="active" href="index.php">Home</a></li>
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
                  <span class=" d-lg-inline-flex profile">Guest</span>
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
  <section class="banner-area relative" id="home" style="  background: url(img/indexbg.jpg) no-repeat center center/cover;  object-fit: cover !important;">
    <div class="container">
      <div class="row fullscreen align-items-center justify-content-center" style="height: 735px">
        <div class="col-lg-10">
          <div class="banner-content text-center">
            <h1 class="text-uppercase">Beat Drop</h1>
            <p class="text-uppercase mx-auto">Feel the beat drop, and let go</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Songs -->
  <div class="container-fluid my-4 ">

    <!-- Songs Tab Pane -->
    <!-- LATEST SONGS SECTION -->
    <div class="d-flex justify-content-between align-items-center mt-5">
      <h1 class="homehd ">NEW SONGS</h1>
      <a href="music.php#song" class="see-all-link">See All</a>
    </div>
    <div class="row g-4">
      <?php while ($song = mysqli_fetch_assoc($songResult)) { ?>
        <div class="col-6 col-md-4 col-lg-2.4">
          <div class="card music-card mb-4" data-bs-toggle="modal" data-bs-target="#audioModal"
            data-title="<?php echo $song['title']; ?>"
            data-artist="<?php echo $song['artist_name']; ?>"
            data-thumbnail="../ADMIN/music_pic/<?php echo $song['thumbnail']; ?>"
            data-audio="../ADMIN/audios/<?php echo $song['file_path']; ?>">
            <div class="image-wrapper">
              <img src="../ADMIN/music_pic/<?php echo $song['thumbnail']; ?>" class="card-img-top" alt="Album Cover" />
              <?php if ($song['is_new'] == 1) { ?>
                <span class="badge bgcolor new-badge">New</span>
              <?php } ?>
            </div>
            <div class="play-icon"><i class="fas fa-play-circle"></i></div>
            <div class="card-body">
              <h5 class="card-title"><?php echo $song['title']; ?></h5>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>


  <!-- Videos Section -->
  <div class="container-fluid my-4 ">


    <div class="d-flex justify-content-between align-items-center mt-5">
      <h1 class="homehd ">NEW VIDEOS</h1>
      <a href="video.php#song" class="see-all-link">See All</a>
    </div>
    <!-- <h1 class="homehd mt-5 mb-4">LATEST NEW VIDEOS</h1> -->
    <div class="row g-4">
      <?php while ($video = mysqli_fetch_assoc($videoResult)) { ?>
        <div class="col-6 col-md-4 col-lg-2.4">
          <div class="card music-card mb-4" data-bs-toggle="modal" data-bs-target="#videoModal"
            data-title="<?php echo $video['video_title']; ?>"
            data-artist="<?php echo $video['artist_name']; ?>"
            data-thumbnail="../ADMIN/music_pic/<?php echo $video['thumbnail']; ?>"
            data-audio="../ADMIN/video/<?php echo $video['file_path']; ?>">
            <div class="image-wrapper">
              <img src="../ADMIN/music_pic/<?php echo $video['thumbnail']; ?>" class="card-img-top" alt="Album Cover" />
              <?php if ($video['is_new'] == 1) { ?>
                <span class="badge bgcolor new-badge">New</span>
              <?php } ?>
            </div>
            <div class="play-icon"><i class="fas fa-play-circle"></i></div>
            <div class="card-body">
              <h5 class="card-title"><?php echo $video['video_title']; ?></h5>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>

  <!-- ARTISTTS Section -->
  <div class="container-fluid my-4 ">
    <div class="d-flex justify-content-between align-items-center mt-5">
      <h1 class="homehd ">Our Artist</h1>
      <a href="music.php#artist" class="see-all-link">See All</a>
    </div>
    <div class="row g-4">
      <?php
      $artistQuery = "SELECT DISTINCT artist.artist_id, artist.artist_name, artist.artist_pic 
                        FROM artist 
                        JOIN audio ON audio.artistId = artist.artist_id
                        limit 5";
      $artistResult = mysqli_query($connection, $artistQuery);

      while ($artistRow = mysqli_fetch_assoc($artistResult)) { ?>
        <div class="col-6 col-md-4 col-lg-2.4">
          <a href="artist_songs.php?artistID=<?php echo $artistRow['artist_id']; ?>">
            <div class="card artistcard mb-4">
              <img src="../ADMIN/music_pic/<?php echo $artistRow['artist_pic']; ?>" class="card-img-top" alt="Artist Picture" />
              <div class="card-body">
                <h5 class="card-title"><?php echo $artistRow['artist_name']; ?></h5>
              </div>
            </div>
          </a>
        </div>
      <?php } ?>
    </div>
  </div>

  <!-- SONG ALBUMS Section-->
  <div class="container-fluid my-4 ">
    <div class="d-flex justify-content-between align-items-center mt-5">
      <h1 class="homehd">AUDIO ALBUMS</h1>
      <a href="music.php#album" class="see-all-link">See All</a>
    </div>

    <div class="row">
      <?php
      $albumQuery = "SELECT albums.album_id, albums.album_name, audio.thumbnail 
                     FROM audio 
                     JOIN albums ON audio.albumId = albums.album_id
                     GROUP BY albums.album_id 
                     ORDER BY albums.album_release DESC 
                     LIMIT 5";
      $albumResult = mysqli_query($connection, $albumQuery);
      while ($albumRow = mysqli_fetch_assoc($albumResult)) { ?>
        <div class="col-6 col-md-4 col-lg-2.4">
          <a href="album_songs.php?album_id=<?php echo $albumRow['album_id']; ?>">
            <div class="card music-card mb-4">
              <img src="../ADMIN/music_pic/<?php echo $albumRow['thumbnail']; ?>" class="card-img-top" alt="Album Cover" />
              <div class="card-body">
                <h5 class="card-title"><?php echo $albumRow['album_name']; ?></h5>
              </div>
            </div>
          </a>
        </div>
      <?php } ?>
    </div>
  </div>

  <!-- videos Album section -->
  <div class="container-fluid my-5 ">
    <div class="d-flex justify-content-between align-items-center mt-5">
      <h1 class="homehd">VIDEO ALBUMS</h1>
      <a href="video.php#album" class="see-all-link">See All</a>
    </div>
    <div class="row">
      <?php
      $albumQuery = "SELECT DISTINCT albums.album_id, albums.album_name, video.thumbnail 
                       FROM video 
                       JOIN albums ON video.albumId = albums.album_id
                       GROUP BY albums.album_id 
                        ORDER BY albums.album_release DESC
                        LIMIT 5";

      $albumResult = mysqli_query($connection, $albumQuery);
      while ($albumRow = mysqli_fetch_assoc($albumResult)) { ?>
        <div class="col-6 col-md-4 col-lg-2.4">
          <a href="album_video.php?album_id=<?php echo $albumRow['album_id']; ?>">
            <div class="card music-card mb-4">
              <img src="../ADMIN/music_pic/<?php echo $albumRow['thumbnail']; ?>" class="card-img-top" alt="Album Cover" />
              <div class="card-body">
                <h5 class="card-title"><?php echo $albumRow['album_name']; ?></h5>
              </div>
            </div>
          </a>
        </div>
      <?php } ?>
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
            Copyright &copy;<script>
              document.write(new Date().getFullYear());
            </script> All rights reserved | Offical Music Website <a href="index.php">SOUND.COM</a> </p>
        </div>
      </div>
    </div>
  </footer>

























  <!-- AUDIO MODAL -->
  <div class="modal fade" id="audioModal" tabindex="-1" aria-labelledby="audioModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 20px; background-color: #1a1a2e; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.22) 0px 15px 12px; border-right: 1px solid rgb(11, 23, 57); border-style: solid; border-color: rgb(11, 23, 57);">
        <div class="modal-header border-0">
          <button type="button" class="custom-close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body text-center">
          <img id="audio-thumbnail" src="" class="img-fluid mb-3" alt="Album Cover" style="width: 100%; max-width: 300px; border-radius: 15px;">
          <h5 id="audio-title" class="modal-title mb-2" style="font-weight: bold;"></h5>
          <p id="audio-artist" class="text-muted mb-4" style="font-size: 0.9rem;"></p>
          <audio id="audio-player" controls style="width: 100%"></audio>
        </div>
      </div>
    </div>
  </div>




  <!-- VIDEOOOO MODALLL -->

  <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 20px; background-color: #1a1a2e; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.22) 0px 15px 12px; border-right: 1px solid rgb(11, 23, 57); border-style: solid; border-color: rgb(11, 23, 57);">
        <div class="modal-header border-0">
          <button type="button" class="custom-close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body text-center">
          <img id="video-thumbnail" src="" class="img-fluid mb-3" alt="Video Thumbnail" style=" width: 100%; max-width: 70px; height: 70px;   border-radius: 15px;">
          <h5 id="video-title" class="modal-title"></h5>
          <p id="video-artist" class="text-muted mb-4"></p>
          <video id="video-player" controls style="width: 100%"></video>
        </div>
        <!--  <div class="modal-body text-center">
          <img id="song-thumbnail" src="" class="img-fluid mb-3" alt="Album Cover" style="width: 100%; max-width: 70px; 
				 border-radius: 15px;">
          <h5 id="song-title" class="modal-title mb-1"></h5>
          <p id="song-artist" class="text-muted mb-2" ></p>
          <video id="song-audio" controls style="width: 100%"></video>
        </div> -->
      </div>
    </div>
  </div>

  <!-- \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\ -->
  <!-- JavaScript to Handle Modal and Audio Playback -->
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      // Handle audio modal
      document.querySelectorAll(".card.music-card[data-bs-target='#audioModal']").forEach(card => {
        card.addEventListener("click", function() {
          const title = this.getAttribute("data-title");
          const artist = this.getAttribute("data-artist");
          const thumbnail = this.getAttribute("data-thumbnail");
          const audioPath = this.getAttribute("data-audio");

          // Set modal content
          document.getElementById("audio-title").textContent = title;
          document.getElementById("audio-artist").textContent = artist;
          document.getElementById("audio-thumbnail").src = thumbnail;
          document.getElementById("audio-player").src = audioPath;
        });
      });

      // Handle video modal
      document.querySelectorAll(".card.music-card[data-bs-target='#videoModal']").forEach(card => {
        card.addEventListener("click", function() {
          const title = this.getAttribute("data-title");
          const artist = this.getAttribute("data-artist");
          const thumbnail = this.getAttribute("data-thumbnail");
          const videoPath = this.getAttribute("data-audio");

          // Set modal content
          document.getElementById("video-title").textContent = title;
          document.getElementById("video-artist").textContent = artist;
          document.getElementById("video-thumbnail").src = thumbnail;
          document.getElementById("video-player").src = videoPath;
        });
      });

      // Clear media sources when modal is closed
      $("#audioModal").on("hidden.bs.modal", function() {
        document.getElementById("audio-player").src = "";
      });
      $("#videoModal").on("hidden.bs.modal", function() {
        document.getElementById("video-player").src = "";
      });
    });
  </script>


  <!-- Footer -->
  <script src="js/navbar.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
  <!-- <script src="js/bootstrap.bundle.min.js"></script> -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>
</body>

</html>