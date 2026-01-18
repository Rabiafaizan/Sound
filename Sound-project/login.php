<?php
session_start();
include 'config.php';

if (isset($_SESSION['admin_name'])) {
  header('Location: ../ADMIN/index.php');
  exit();
}

if (isset($_SESSION['user_name'])) {
  header('Location: index.php');
  exit();
}

if (isset($_POST['submit'])) {
  $useremail = $_POST['email'];
  $userpass = $_POST['password'];

  // Admin login check
  if ($useremail === "admin@gmail.com" && $userpass === '@admin') {
    $_SESSION['admin_name'] = "ADMIN";
    header('Location: ../ADMIN/index.php');
    exit();
  }

  // User login check
  $query = "SELECT * FROM `users` WHERE email = '$useremail'";
  $val = mysqli_query($connection, $query);

  if ($val && mysqli_num_rows($val) > 0) {
    $data = mysqli_fetch_assoc($val);

    // Validate user password
    if ($userpass === $data['password'] && $data['role'] === 'user') {
      $_SESSION['user_name'] = $data['name'];
      header('Location: index.php');
      exit();
    } else {
      echo "<script>alert('Incorrect password or unauthorized access level !')</script>";
    }
  } else {
    echo "<script>alert('User credentials are incorrect or user does not exist!')</script>";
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
<style>
  .form-control:disabled,
  .form-control:read-only {
    background-color: transparent !important;
    opacity: 1;
  }

  .form-control {
    /* border-radius: 10px !important; */
    border-color: #e7a100 !important;
    background-color: transparent !important;

  }

  .form-control:focus {
    border: 3px solid #e7a100 !important;
    box-shadow: none !important;
    background-color: transparent !important;
  }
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






  <!-- CONTACT FORM -->

  <div class="main-w3layouts wrapper">
    <!-- <h1>Signup</h1> -->
    <div class="main-agileinfo">
      <div class="agileits-top">
        <h1 class="contactHd mb-5">Login Now</h1>
        <form action="#" method="POST" onsubmit="return validation()">

          <div class="mb-4 mt-3">
            <input class="text" type="email" id="email" name="email" autocomplete="new-email" placeholder="Email">
            <span id="email-error"></span>
          </div>


          <div class="mb-4 mt-3">
            <input class="text " type="password" id="password" name="password" autocomplete="new-password" placeholder="Password">
            <span id="password-error"></span>

          </div>

          <input type="submit" name="submit" id="submit" value="LOGIN">
        </form>
        <p>Dont have an Account? <a href="register.php"> Register Now!</a></p>
      </div>
    </div>


  </div>



  <script>
    let validation = () => {
      let myemail = document.getElementById('email').value;
      let myname = document.getElementById('password').value;

      let emailpattren = /^\w+@[a-zA-Z]{5,7}\.[a-zA-Z]{3,4}$/;
      let passwordPattern = /^(?=.*[a-zA-Z])[\w@#$%^&*]{4,}$/;



      let isValid = true;

      // ============================NAME
      if (passwordPattern.test(myname)) {
        document.getElementById('password-error').innerHTML = '';
        document.getElementById('password').classList.add('class-correct');
      } else {
        document.getElementById('password-error').innerHTML = 'Add password';
        document.getElementById('password-error').style.color = 'red';
        document.getElementById('password').classList.add('mess-error');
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