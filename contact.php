<?php
session_start();

// Check if user is logged in, if not redirect to login page
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Contact form handler with multiple options
if (isset($_POST['send'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $number = htmlspecialchars($_POST['number']);
    $message = htmlspecialchars($_POST['message']);

    // Create email content
    $email_content = "
=== NEW CONTACT FORM MESSAGE ===
Date: " . date('Y-m-d H:i:s') . "
Name: $name
Email: $email
Phone: $number

Message:
$message

================================

";

    // Always save to local file
    $log_file = 'contact_messages.txt';
    file_put_contents($log_file, $email_content, FILE_APPEND | LOCK_EX);
    
    // Try to send email using Formspree
    $webhook_url = "https://formspree.io/f/xrbaraav";
    
    $post_data = array(
        'name' => $name,
        'email' => $email,
        'phone' => $number,
        'message' => $message,
        '_replyto' => $email
    );
    
    // Attempt to send via webhook (optional)
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $webhook_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $result = @curl_exec($ch);
    curl_close($ch);
    
    $success_message = 'Message sent successfully! We will get back to you soon. (Message also saved locally)';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact Us</title>

   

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
            <li><a href="listings.php">All Listings</a></li>
            <li><a href="bond_calculator.php">Bond Calculator</a></li>
            <li><a href="#">account <i class="fas fa-angle-down"></i></a>
               <ul>
                  <li><a href="logout.php">logout</a></li>
               </ul>
            </li>
         </ul>
      </section>
   </nav>

</header>

<!-- header section ends -->

<!-- contact section starts  -->

<section class="contact">

   <div class="row">
      <div class="image">
         <img src="images/contact-img.svg" alt="">
      </div>
      <form action="" method="post">
         <?php if (isset($success_message)): ?>
            <div class="success-message" style="color: green; margin-bottom: 20px; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px;">
               <?php echo $success_message; ?>
            </div>
         <?php endif; ?>
         <?php if (isset($error_message)): ?>
            <div class="error-message" style="color: red; margin-bottom: 20px; padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px;">
               <?php echo $error_message; ?>
            </div>
         <?php endif; ?>
         <h3>get in touch</h3>
         <input type="text" name="name" required maxlength="50" placeholder="enter your name" class="box">
         <input type="email" name="email" required maxlength="50" placeholder="enter your email" class="box">
         <input type="number" name="number" required maxlength="10" max="9999999999" min="0" placeholder="enter your number" class="box">
         <textarea name="message" placeholder="enter your message" required maxlength="1000" cols="30" rows="10" class="box"></textarea>
         <input type="submit" value="send message" name="send" class="btn">
      </form>
   </div>

</section>

<!-- contact section ends -->

<!-- faq section starts  -->

<section class="faq" id="faq">

   <h1 class="heading">FAQ</h1>

   <div class="box-container">

      <div class="box active">
         <h3><span>how to cancel booking?</span><i class="fas fa-angle-down"></i></h3>
         <p></p>
      </div>

   

      <div class="box">
         <h3><span>where can I pay the rent?</span><i class="fas fa-angle-down"></i></h3>
         <p></p>
      </div>

      <div class="box">
         <h3><span>how to contact with the buyers?</span><i class="fas fa-angle-down"></i></h3>
         <p></p>
      </div>

      

      

   </div>

</section>

<!-- faq section ends -->










<!-- footer section starts  -->

<footer class="footer">

   <section class="flex">

      <div class="box">
         <a href="tel:073 495 8425"><i class="fas fa-phone"></i><span>073 495 8425</span></a>
         <a href="tel:018 381 4544"><i class="fas fa-phone"></i><span>018 381 4544</span></a>
         <a href="PHELE@GMAIL.COM"><i class="fas fa-envelope"></i><span>Phele@gmail.com</span></a>
         <a href="#"><i class="fas fa-map-marker-alt"></i><span>Mafikeng, South Africa - 2745</span></a>
      </div>

      <div class="box">
         <a href="home.php"><span>home</span></a>
         <a href="about.php"><span>about</span></a>
         <a href="contact.php"><span>contact</span></a>
         <a href="listings.php"><span>all listings</span></a>
      </div>

      

   </section>

   <div class="credit">PHELE AGENCY</div>

</footer>

<!-- footer section ends -->


<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>