<?php
include 'config.php';
session_start();

$name = $address = $number = $email = $password = "";
$nameerror = $addresserror = $numbererror = $emailerror = $passworderror = "";

if (isset($_POST['submit'])) {
    $name = sanitize_data($_POST['name']);
    $address = sanitize_data($_POST['address']);
    $number = sanitize_data($_POST['number']);
    $email = sanitize_data($_POST['email']);
    $password = sanitize_data($_POST['password']);

    // Validate Name
    if (empty($name)) {
        $nameerror = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z ]{3,10}$/", $name)) {
        $nameerror = "Name must contain only letters and spaces, and be between 3 and 10 characters.";
    }

    // Validate Address
    if (empty($address)) {
        $addresserror = "Address is required";
    } elseif (strlen($address) < 10) {
        $addresserror = "Address must be at least 10 characters long.";
    }

    // Validate Phone Number
    if (empty($number)) {
        $numbererror = "Phone number is required";
    } elseif (!preg_match("/^[0-9]{10}$/", $number)) {
        $numbererror = "Phone number must be exactly 10 digits.";
    }

    // Validate Email
    if (empty($email)) {
        $emailerror = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailerror = "Invalid email format.";
    }

    // Validate Password
    if (empty($password)) {
        $passworderror = "Password is required";
    } else {
        if (!preg_match("#[a-z]+#", $password)) {
            $passworderror .= " Password must include at least one lowercase letter.";
        }
        if (!preg_match("#[A-Z]+#", $password)) {
            $passworderror .= " Password must include at least one uppercase letter.";
        }
        if (!preg_match("#[^\w]#", $password)) {
            $passworderror .= " Password must include at least one special character.";
        }
    }

    // If no errors, insert into the database
    if (empty($nameerror) && empty($addresserror) && empty($numbererror) && empty($emailerror) && empty($passworderror)) {
        $checkemail = "SELECT * FROM users WHERE email='$email'";
        $checkemail_run = mysqli_query($connection, $checkemail);

        if (mysqli_num_rows($checkemail_run) > 0) {
            $emailerror = "Email Already Exists";
        } else {
            $insert = "INSERT INTO `users`(`name`, `address`, `phone`, `email`, `password`) 
                       VALUES ('$name','$address','$number','$email','$password')";

            if (mysqli_query($connection, $insert)) {
                echo '<script>alert("Message inserted successfully!");</script>';
                header("Location: login.php");
                exit();
            } else {
                echo "Error: " . mysqli_error($connection);
            }
        }
    }
}

// Function to sanitize input data
function sanitize_data($data)
{
    return htmlspecialchars(stripslashes(trim($data)));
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


  
   


  <!-- CONTACT FORM -->

  <div class="main-w3layouts wrapper">
    <!-- <h1>Signup</h1> -->
    <div class="main-agileinfo">
      <div class="agileits-top">
        <h1 class="contactHd mb-5">Register Now</h1>
        <form action="#" method="POST">
          <div class="mb-4 mt-3"> <input class="text" type="text" id="name" name="name" autocomplete="new-name" placeholder="Name" value="<?= htmlspecialchars($name) ?>">
          <small style="color: red;"><?= $nameerror ?></small>
        </div>
        
        <div class="mb-4 mt-3"> 
          <input class="text " id="address" type="text" name="address" placeholder="Address"  value="<?= htmlspecialchars($address) ?>">
          <small style="color: red;"><?= $addresserror ?></small>
          
          </div>

          <div class="mb-4 mt-3"> 
            <input class="text " id="number" type="number" name="number" placeholder="Number" value="<?= htmlspecialchars($number) ?>">
            <small style="color: red;"><?= $numbererror ?></small>
          
          </div>
         
          <div class="mb-4 mt-3"> 
            <input class="text " id="email" type="email" name="email" autocomplete="new-email" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
            <small style="color: red;"><?= $emailerror ?></small>
          </div>

         

          <div class="mt-3"> 
            <input class="text " id="password" type="password" name="password" autocomplete="new-password" placeholder="Password">
            <small style="color: red;"><?= $passworderror ?></small>
           
          </div>

          <input type="submit" name="submit" id="submit" value="SIGNIN">
        </form>
        <p>Already have an Account? <a href="login.php"> Login Now!</a></p>
      </div>
    </div>


  </div>



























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