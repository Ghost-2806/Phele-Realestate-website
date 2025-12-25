<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php'; // Database connection

$message = '';

if (isset($_POST['submit'])) {
    try {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['pass'];
        $confirm_password = $_POST['c_pass'];

        // Check if passwords match
        if ($password !== $confirm_password) {
            $message = "Passwords do not match!";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Check if the email already exists
            $checkEmailQuery = "SELECT * FROM users WHERE email = ?";
            $stmt = $conn->prepare($checkEmailQuery);
            
            if (!$stmt) {
                $message = "Database error: " . $conn->error;
            } else {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $message = "Email is already registered!";
                } else {
                    // Insert the new user into the database
                    $insertQuery = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
                    $stmt = $conn->prepare($insertQuery);
                    
                    if (!$stmt) {
                        $message = "Database error: " . $conn->error;
                    } else {
                        $stmt->bind_param("sss", $name, $email, $hashed_password);

                        if ($stmt->execute()) {
                            $message = "Registration successful! Redirecting to login...";
                            header("refresh:2;url=login.php");
                        } else {
                            $message = "Error: " . $stmt->error;
                        }
                    }
                }
            }
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>

   

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<!-- header section starts  -->

<header class="header">

   <nav class="navbar nav-1">
      <section class="flex">
         <a href="home.php" class="logo"><i class="fas fa-house"></i>PHELE AGENCY</a>

      </section>
   </nav>

   <nav class="navbar nav-2">
      <section class="flex">
         <div id="menu-btn" class="fas fa-bars"></div>

         <div class="menu">
            <ul>
               <li><a href="home.php"><i class="fas fa-arrow-left"></i> Back</a></li>
               <li><a href="#">help<i class="fas fa-angle-down"></i></a>
                  <ul>
                     <li><a href="about.php">about us</a></i></li>
                     <li><a href="contact.php">contact us</a></i></li>
                     <li><a href="contact.php#faq">FAQ</a></i></li>
                  </ul>
               </li>
            </ul>
         </div>

         <ul>
            <li><a href="#">account <i class="fas fa-angle-down"></i></a>
               <ul>
                  <li><a href="login.php">login</a></li>
                  <li><a href="register.php">register</a></li>
               </ul>
            </li>
         </ul>
      </section>
   </nav>

</header>

<!-- header section ends -->

<!-- register section starts  -->

<section class="form-container">

   <?php if (!empty($message)): ?>
      <div style="padding: 10px; margin: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px;">
         <?php echo $message; ?>
      </div>
   <?php endif; ?>

   <form action="" method="post">
      <h3>create an account!</h3>
      <input type="text" name="name" required maxlength="50" placeholder="enter your name" class="box">
      <input type="email" name="email" required maxlength="50" placeholder="enter your email" class="box">
      <input type="password" name="pass" required maxlength="20" placeholder="enter your password" class="box">
      <input type="password" name="c_pass" required maxlength="20" placeholder="confirm your password" class="box">

      <p>already have an account? <a href="login.php">Login in now</a></p>
      <input type="submit" value="register now" name="submit" class="btn">
   </form>

</section>

<!-- register section ends -->












<!-- footer section starts  -->

<footer class="footer">

   <section class="flex">

      <div class="box">
         <a href="tel:073 495 8425"><i class="fas fa-phone"></i><span>073 495 8425</span></a>
         <a href="tel:018 381 4544"><i class="fas fa-phone"></i><span>018 381 4544</span></a>
         <a href="#"><i class="fas fa-envelope"></i><span>Phele@gmail.com</span></a>
         <a href="#"><i class="fas fa-map-marker-alt"></i><span>Mafikeng, South Africa - 2745</span></a>
      </div>

      <div class="box">
         <a href="home.php"><span>home</span></a>
         <a href="about.php"><span>about</span></a>
         <a href="contact.php"><span>contact</span></a>
      </div>

      

   </section>

   <div class="credit">PHELE AGENCY</div>

</footer>

<!-- footer section ends -->


<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>
