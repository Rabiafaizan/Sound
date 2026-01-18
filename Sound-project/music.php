
<?php
session_start();
include 'config.php';
if (isset($_POST['rating']) && isset($_POST['audio_id'])) {
 
    $audio_id = $_POST['audio_id'];
    $rating = $_POST['rating'];


    if (empty($audio_id)) {
        die("Error: audio_id is missing");
    }

    
    $sql = "INSERT INTO reviews (audio_id, rating) VALUES ('$audio_id', '$rating')";
    if (mysqli_query($connection, $sql)) {
        echo '<script>
            alert("Review submitted successfully!");
            window.location.href = "music.php";
        </script>';
        exit;
    }
    else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>



<?php


// Fetch song details
$query = "SELECT audio.title, audio.audio_id, audio.thumbnail, audio.file_path, 
artist.artist_name, albums.album_name, genre.genre_name 
          FROM audio 
          JOIN artist ON audio.artistId = artist.artist_id 
          JOIN albums ON audio.albumId = albums.album_id 
          JOIN genre ON audio.genreId = genre.id";
$result = mysqli_query($connection, $query);

// Fetch review count for each song
$review_query = "SELECT COUNT(*) AS review_count, audio_id FROM reviews GROUP BY audio_id";
$review_result = mysqli_query($connection, $review_query);

// Store review count for each song in an associative array
$review_counts = [];
while ($review_data = mysqli_fetch_assoc($review_result)) {
    $review_counts[$review_data['audio_id']] = $review_data['review_count'];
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
  <style>

    .active {
      color: #296ec8 !important;
    }

    .tab-pane {
      transition: opacity 0.3s ease-in-out;
    }

    .tab-pane.show {
      opacity: 1;
    }

    .tab-pane {
      opacity: 0;
    }


    .nav-tabs .nav-link {
      font-family: "Poppins", sans-serif;
      font-size: 15px;
      font-weight: 500;
      color: #fff;
      border: 2px solid #01224d;
      text-transform: uppercase;
      width: 150px;
      background-color: transparent;
      transition: color 0.3s;
    }

    .nav-tabs .nav-link:hover {
      color: #296ec8;
      border: 2px solid #01224d;
      border-top-left-radius: 5px;
      border-top-right-radius: 5px;
      background-color: transparent;
    }

    .nav-tabs .nav-link.active {
      color: #fff;
      border-top-left-radius: 5px;
      border-top-right-radius: 5px;
      border: 2px solid #01224d;
      background-color: #01224d;
    }

    .nav-tabs {
      border-bottom: 1px solid #3030307e !important;
    }

    .tab-content {
      margin-top: 20px;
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

    .form-control {
      background: transparent !important;
      border: 2px solid #296ec8;
      border-radius: 20px;
      color: #fff !important;
    }

    .form-control:focus {
      box-shadow: none !important;
      border: 2px solid #296ec8;
    }



/* Submit button styling */
button[type="submit"] {
  font-family: poppins;
  text-transform: uppercase;
  padding: 10px 20px;
  font-size: 14px;
    color: #fff;
    background: #181682;
    outline: none;
    border: 1px solid #181682;
    cursor: pointer;
    width: 30%;
    margin: 2em 0;
    letter-spacing: 4px;
}

button[type="submit"]:focus {
box-shadow: none !important;
}

.btn{
  border-radius: 0px !important;
}


  </style>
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
              <a class="active" href="music.php">Music</a>
            </li>
            <li>
              <a href="video.php">Videos</a>
            </li>
            <li><a href="contact.php">Contact</a></li>
            <!-- DROP DOWN -->
            <li class="has-children">
            <?php if (isset($_SESSION['user_name'])): ?>
                <a href="" class="nav-link">
                  <span class="d-lg-inline-flex profile"><?php echo $_SESSION['user_name']; ?> </span>

                </a>
                <ul class="dropdown">
                  <li><a href="logout.php">Logout</a></li>
                </ul>
              <?php else: ?>
                <a href="" class="nav-link">
                  <span class="d-lg-inline-flex profile">Guest</span>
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
  <section class="banner-area relative" id="home">
    <div class="container">
      <div class="row fullscreen align-items-center justify-content-center" style="height: 735px">
        <div class="col-lg-10">
          <div class="banner-content text-center">
            <h1 class="text-uppercase">Listen Now</h1>
            <p class="text-uppercase mx-auto">Ride the Soundwave</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Live Search Bar Section -->

  <section class="live-search-area text-center py-4">
    <div class="container">
      <div class="search-wrapper">
        <input type="text" id="searchInput" class="form-control"
          placeholder="Search for songs, albums, artists..." />
        <i class="fas fa-search search-icon"></i>
      </div>
    </div>
  </section>




  <!-- Tab Navigation -->
  <div class="container mt-5">
    <ul class="nav nav-tabs justify-content-center" style="gap: 3px;" id="musicTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="song-tab" data-bs-toggle="tab" data-bs-target="#song" type="button" role="tab">Song</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="album-tab" data-bs-toggle="tab" data-bs-target="#album" type="button" role="tab">Album</button>
      </li>
      <!-- Additional Tabs -->
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="year-tab" data-bs-toggle="tab" data-bs-target="#year" type="button" role="tab">Year</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="artist-tab" data-bs-toggle="tab" data-bs-target="#artist" type="button" role="tab">Artist</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="genre-tab" data-bs-toggle="tab" data-bs-target="#genre" type="button" role="tab">Genre</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="language-tab" data-bs-toggle="tab" data-bs-target="#language" type="button" role="tab">language</button>
      </li>
    </ul>
  </div>
  <!--  -->
  <!-- Tab Content -->
  <div class="container my-4 tab-content" id="musicTabContent">

    <!-- Songs Tab Pane -->
    <div class="tab-pane fade show active" id="song" role="tabpanel" aria-labelledby="song-tab">
  <h1 class="songhd">LATEST SONGS</h1>
  <div class="row">
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <div class="col-lg-3 col-md-4 mb-4">
      <div class="card music-card" data-bs-toggle="modal" data-bs-target="#musicModal"
    data-title="<?php echo $row['title']; ?>"
    data-artist="<?php echo $row['artist_name']; ?>"
    data-thumbnail="../ADMIN/music_pic/<?php echo $row['thumbnail']; ?>"
    data-audio="../ADMIN/audios/<?php echo $row['file_path']; ?>"
    data-audio-id="<?php echo $row['audio_id']; ?>"
    data-review-count="<?php 
        // Get the review count from the database for the current song
        $review_query = "SELECT COUNT(*) AS review_count FROM reviews WHERE audio_id = '" . $row['audio_id'] . "'";
        $review_result = mysqli_query($connection, $review_query);
        $review_data = mysqli_fetch_assoc($review_result);
        echo $review_data['review_count']; // Display the review count
    ?>">
  <img src="../ADMIN/music_pic/<?php echo $row['thumbnail']; ?>" class="card-img-top" alt="Album Cover" />
  <div class="play-icon">
    <i class="fas fa-play-circle"></i>
  </div>
  <div class="card-body">
    <h5 class="card-title"><?php echo $row['title']; ?></h5>
    <p class="card-text"><?php echo $row['artist_name']; ?></p>
  </div>
</div>

</div>

    <?php } ?>
  </div>
</div>


    <!-- Albums Tab Pane -->
    <div class="tab-pane fade" id="album" role="tabpanel" aria-labelledby="album-tab">
      <h1 class="songhd">LATEST ALbum</h1>

      <div class="row">
        <?php
        $albumQuery = "SELECT albums.album_id, albums.album_name, audio.thumbnail 
               FROM audio 
               JOIN albums ON audio.albumId = albums.album_id
               GROUP BY albums.album_id";
        $albumResult = mysqli_query($connection, $albumQuery);
        while ($albumRow = mysqli_fetch_assoc($albumResult)) { ?>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-4 ">
            <a href="album_songs.php?album_id=<?php echo $albumRow['album_id']; ?>">
              <div class="card music-card">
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
    <!-- Year tab -->
    <div class="tab-pane fade" id="year" role="tabpanel" aria-labelledby="year-tab">
      <h1 class="songhd">Albums by Year</h1>
      <div class="row">
        <?php
        $yearQuery = "SELECT DISTINCT album_release 
                      FROM albums 
                      ORDER BY album_release DESC";
        $yearResult = mysqli_query($connection, $yearQuery);

        while ($yearRow = mysqli_fetch_assoc($yearResult)) {
          $year = $yearRow['album_release'];
        ?>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <a href="year.php?year=<?php echo $year; ?>">
              <div class="card music-card">
                <img src="img/year-pic.png" class="card-img-top" alt="Album Cover" />
                <div class="card-body">
                  <h5 class="card-title"><?php echo $year; ?></h5>
                </div>
              </div>
            </a>
          </div>
        <?php } ?>
      </div>
    </div>


    <!-- Artist Section -->
    <div class="tab-pane fade" id="artist" role="tabpanel" aria-labelledby="artist-tab">
      <h1 class="songhd">Artists</h1>
      <div class="row">
        <?php
        $artistQuery = "SELECT DISTINCT artist.artist_id, artist.artist_name, artist.artist_pic 
                        FROM artist 
                        JOIN audio ON audio.artistId = artist.artist_id";
        $artistResult = mysqli_query($connection, $artistQuery);

        while ($artistRow = mysqli_fetch_assoc($artistResult)) { ?>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <a href="artist_songs.php?artistID=<?php echo $artistRow['artist_id']; ?>">
              <div class="card artistcard">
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

    <!-- GENRE -->

    <div class="tab-pane fade" id="genre" role="tabpanel" aria-labelledby="genre-tab">
      <h1 class="songhd">Genre</h1>
      <div class="row">
        <?php
        $genQuery = "SELECT DISTINCT genre_name FROM genre";
        $genResult = mysqli_query($connection, $genQuery);

        while ($genRow = mysqli_fetch_assoc($genResult)) {
          $genre = $genRow['genre_name'];
        ?>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <a href="genre.php?genre=<?php echo urlencode($genre); ?>">
              <div class="card music-card">
                <img src="img/musix.gif" class="card-img-top" alt="Genre Image" />
                <div class="card-body">
                  <h5 class="card-title"><?php echo htmlspecialchars($genre); ?></h5>
                </div>
              </div>
            </a>
          </div>
        <?php } ?>
      </div>
    </div>

    <!-- Language -->
    <div class="tab-pane fade" id="language" role="tabpanel" aria-labelledby="language-tab">
      <h1 class="songhd">Language</h1>
      <div class="row">
        <?php
        $langQuery = "SELECT DISTINCT `language` 
                      FROM audio";
        $lanResult = mysqli_query($connection, $langQuery);

        while ($langRow = mysqli_fetch_assoc($lanResult)) { ?>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <a href="language.php?langID=<?php echo $langRow['language']; ?>">
              <div class="card music-card">
                <img src="img/musix.gif" class="card-img-top" alt="Artist Picture" />
                <div class="card-body">
                  <h5 class="card-title"><?php echo $langRow['language']; ?></h5>
                </div>
              </div>
            </a>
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
            Copyright &copy;<script>
              document.write(new Date().getFullYear());
            </script> All rights reserved | Offical Music Website <a href="index.php">SOUND.COM</a> </p>
        </div>
      </div>
    </div>
  </footer>











  <!-- \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\ -->

<!-- Modal -->
<div class="modal fade" id="musicModal" tabindex="-1" aria-labelledby="musicModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 20px; background-color: #1a1a2e; box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.22) 0px 15px 12px; border-right: 1px solid rgb(11, 23, 57); border-style: solid; border-color: rgb(11, 23, 57);">
      <div class="modal-header border-0">
        <button type="button" class="custom-close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body text-center">
        <img id="song-thumbnail" src="" class="img-fluid mb-3" alt="Album Cover" style="width: 100%; max-width: 100px; height:100px; border-radius: 15px;">
        <h5 id="song-title" class="modal-title mb-2" style="font-weight: bold;"></h5>
        <div class="review-count mb-3">
    <span id="review-count">Reviews: 0</span>
  </div>
        <audio id="song-audio" controls style="width: 100%"></audio>

        <!-- Review Section -->
        <div class="review-section mt-5">
          <form action="" method="POST">
            <input type="hidden" name="audio_id" id="audio-id" value="">
            <div class="star-rating">
              <input type="radio" id="star5" name="rating" value="5" required>
              <label for="star5">★</label>
              <input type="radio" id="star4" name="rating" value="4">
              <label for="star4">★</label>
              <input type="radio" id="star3" name="rating" value="3">
              <label for="star3">★</label>
              <input type="radio" id="star2" name="rating" value="2">
              <label for="star2">★</label>
              <input type="radio" id="star1" name="rating" value="1">
              <label for="star1">★</label>
            </div>
            <button type="submit" class="btn btn-primary  mt-3">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>



  <!-- \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\ -->
  <!-- JavaScript to Handle Modal and Audio Playback -->



  <script>
document.addEventListener("DOMContentLoaded", function() {
  const musicModal = document.getElementById("musicModal");
  const songTitle = document.getElementById("song-title");
  const songArtist = document.getElementById("song-artist");
  const songThumbnail = document.getElementById("song-thumbnail");
  const songAudio = document.getElementById("song-audio");
  const audioIdField = document.getElementById("audio-id");  // Hidden input for audio_id
  const reviewCount = document.getElementById("review-count");

  // Add event listener for each card to populate modal when it's clicked
  document.querySelectorAll(".music-card").forEach((card) => {
    card.addEventListener("click", function() {
      // Set modal values dynamically using the data-* attributes of the clicked card
      songTitle.textContent = this.getAttribute("data-title");
      songThumbnail.src = this.getAttribute("data-thumbnail");
      songAudio.src = this.getAttribute("data-audio");

      // Set the hidden input value for audio_id
      audioIdField.value = this.getAttribute("data-audio-id");  // Get the audio_id from data attribute
    });
  });

  // When the modal is shown, populate it with the song data
  $('#musicModal').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var title = button.data('title'); // Extract info from data-* attributes
    var artist = button.data('artist');
    var thumbnail = button.data('thumbnail');
    var audio = button.data('audio');
    var audioId = button.data('audio-id');
    var reviewCountValue = button.data('review-count'); // If you need review count data

    // Update the modal's content
    var modal = $(this);
    modal.find('#song-title').text(title);
    modal.find('#song-artist').text(artist);
    modal.find('#song-thumbnail').attr('src', thumbnail);
    modal.find('#song-audio').attr('src', audio);
    modal.find('#audio-id').val(audioId);
    modal.find('#review-count').text('Reviews: ' + reviewCountValue);
  });

  // Stop audio when modal is closed
  musicModal.addEventListener("hidden.bs.modal", function() {
    songAudio.pause();
    songAudio.currentTime = 0;
  });
});



  </script>


  <!-- Footer -->
  <script src="js/navbar.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/main.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>


  <script>
document.addEventListener('DOMContentLoaded', function() {
  // Function to handle tab switching and scrolling
  function handleHashNavigation() {
    // Get the hash from URL (e.g., #artist)
    const hash = window.location.hash;

    if (hash) {
      // Remove the # symbol
      const tabId = hash.substring(1);

      // Find the tab button
      const tabButton = document.querySelector(`#${tabId}-tab`);

      if (tabButton) {
        // Create a Bootstrap tab instance and show it
        const tab = new bootstrap.Tab(tabButton);
        tab.show();

        // Scroll to the section after a short delay to ensure content is loaded
        setTimeout(() => {
          tabButton.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }, 200);
      }
    }
  }

  // Handle initial page load
  handleHashNavigation();

  // Handle browser back/forward navigation
  window.addEventListener('hashchange', handleHashNavigation);

  // Initialize search functionality
  document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
      searchInput.addEventListener('keyup', debouncedSearch);
      searchInput.addEventListener('search', debouncedSearch); 
    }
  });

  // Initialize search functionality
  const searchInput = document.getElementById('searchInput');
  if (searchInput) {
    searchInput.addEventListener('keyup', liveSearch);
    searchInput.addEventListener('search', liveSearch); 
  }
});
  </script>

</body>

</html>
