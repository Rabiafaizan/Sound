<?php
session_start();
include 'config.php';

if (isset($_POST["submit"])) {
  $name = $_POST["name"];
  $email = $_POST["email"];
  $message = $_POST["message"];

  $add_query = "INSERT INTO `contact`(`name`, `email`, `message`) 
                  VALUES ('$name', '$email', '$message')";
  $validate = mysqli_query($connection, $add_query);

  if ($validate) {
     echo '<script>
            alert("Message inserted successfully!");
            window.location.href = "contact.php";
          </script>';
    exit();
  } else {
    echo "Error inserting data: " . mysqli_error($connection);
  }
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

  <link rel="stylesheet" href="fonts/icomoon/style.css" />
  <!-- CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

  <link rel="stylesheet" href="css/main.css" />
  <link rel="stylesheet" href="css/contact.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>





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
              <a href="music.php">Music</a>
            </li>
            <li>
              <a href="video.php">Videos</a>
            </li>
            <li><a  class="active" href="contact.php">Contact</a></li>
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
  <section class="banner-area relative" id="home" style="  background: url(img/contact.jpg) no-repeat center center/cover;  object-fit: cover !important;">
    <div class="container">
      <div class="row fullscreen align-items-center justify-content-center" style="height: 735px">
        <div class="col-lg-10">
          <div class="banner-content text-center">
            <h1 class="text-uppercase">play Now</h1>
            <p class="text-uppercase mx-auto">Turn Up the Volume: Trending Hits</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT FORM -->

  <div class="main-w3layouts wrapper">
    <!-- <h1>Signup</h1> -->
    <div class="main-agileinfo">
      <div class="agileits-top">
        <h1 class="contactHd mb-5">Add your Message</h1>
        <form action="#" method="POST" onsubmit="return validation()">
          <div class="mb-4 mt-3"> <input class="text" type="text" id="name" name="name" placeholder="Name">
            <span id="name-error"></span>

          </div>
          <div class="mb-4 mt-3"> 
            <input class="text " id="email" type="email" name="email" placeholder="Email">
            <span  id="email-error"></span>
          </div>

          <div class="mt-3">
             <textarea name="message" id="message" class="text w3lpass" placeholder="Message..." id=""></textarea>
            <span id="mess-error"></span>
          </div>
          <input type="submit" name="submit" id="submit" value="ADD MESSAGE">
        </form>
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



  <script>
    let validation = () => {
      let myname = document.getElementById('name').value;
      let myemail = document.getElementById('email').value;
      let mymessage = document.getElementById('message').value;

      let namepattren = /^[a-zA-Z]{4,}$/;
      let emailpattren = /^\w+@[a-zA-Z]{5,7}\.[a-zA-Z]{3,4}$/;
      let messagepattren = /^[a-zA-Z0-9 !@#$%^&*()>~]{5,}$/;


      let isValid = true;

      // ============================NAME
      if (namepattren.test(myname)) {
        document.getElementById('name-error').innerHTML = '';
        document.getElementById('name').classList.add('class-correct');
      } else {
        document.getElementById('name-error').innerHTML = 'Please Enter Your Name';
        document.getElementById('name-error').style.color = 'red';
        document.getElementById('name').classList.add('mess-error');
        isValid = false;
      }

      // ============================EMAIL
      if (emailpattren.test(myemail)) {
        document.getElementById('email-error').innerHTML = '';
        document.getElementById('email').classList.add('class-correct');
      } else {
        document.getElementById('email-error').innerHTML = 'Please Enter a Valid Email';
        document.getElementById('email-error').style.color = 'red';
        document.getElementById('email').classList.add('mess-error');
        isValid = false;
      }

      // ============================MESSAGE
      if (messagepattren.test(mymessage)) {
        document.getElementById('mess-error').innerHTML = '';
        document.getElementById('message').classList.add('class-correct');
      } else {
        document.getElementById('mess-error').innerHTML = 'Please Enter Your Message';
        document.getElementById('mess-error').style.color = 'red';
        document.getElementById('message').classList.add('mess-error');
        isValid = false;
      }

      return isValid;
    }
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