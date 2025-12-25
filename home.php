<?php
session_start();

// Check if user is logged in, if not redirect to login page
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get user email from session
$userEmail = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/styles.css">
</head>
<body>
   
<!-- header section starts  -->

<header class="header">

   <nav class="navbar nav-1">
      <section class="flex">
         <a href="home.php" class="logo"><i class="fas fa-house"></i>PHELE AGENCY</a>

         <ul>
         </ul>
      </section>

   </nav>

   <nav class="navbar nav-2">
      <section class="flex">
         <div id="menu-btn" class="fas fa-bars"></div>

         <div class="menu">
            <ul>
              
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

<!-- home section starts  -->

<div class="home">

   <section class="center">

      <form id="propertySearchForm" action="search.php" method="GET">
         <h3>find your perfect home</h3>
         <div class="box">
            <p>Select City <span>*</span></p>
            <label class="lb">
                <input type="radio" name="location" value="Mafikeng" required>
                Mafikeng
            </label>
            <br>
            <label class="lb">
                <input type="radio" name="location" value="Guetang">
                Guetang
            </label>
            <br>
            <label class="lb">
                <input type="radio" name="location" value="Pretoria">
                Pretoria
            </label>
         </div>
         <div class="flex">
            <div class="box">
               <p>Property type <span>*</span></p>
               <select name="type" class="input1" required>
                  <option value="flat">flat</option>
                  <option value="house">house</option>
                  <option value="appartment">appartment</option>
               </select>
            </div>
            <div class="box">
               <p>how many Rooms <span>*</span></p>
               <select name="bhk" class="input2" required>
                  <option value="1">1 Room</option>
                  <option value="2">2 Room</option>
                  <option value="3">3 Room</option>
                  <option value="4">4 Room</option>
                  <option value="5">5 Room</option>
                  <option value="6">6 Room</option>
                  <option value="7">7 Room</option>
                  <option value="8">8 Room</option>
                  <option value="9">9 Room</option>
               </select>
            </div>
            <div class="box">
               <p>Payment Plan <span>*</span></p>
               <select name="Payment Plan" class="input4" required>
                  <option value="sale">For sale</option>
                  <option value="monthly">Rental(Monthly)</option>
                  <option value="annual">Rental(Annual)</option>
               </select>
            </div>
         </div>
         <input type="submit" value="search property" name="search" id="search">
      </form>

   </section>

</div>

<!-- home section ends -->

<!-- services section starts  -->

<section class="services">

   <h1 class="heading">our services</h1>

   <div class="box-container">

         <div class="box">
            <img src="images/icon-2.png" alt="">
            <h3>rent house</h3>
            <p>Explore a wide selection of rental properties to find the perfect fit for your lifestyle and budget..</p>
         </div>

         <div class="box">
            <img src="images/icon-1.png" alt="">
            <h3>buy house</h3>
            <p>We offer expert assistance to help you find and purchase your dream home, tailored to your needs and budget.</p>
         </div>

         <div class="box">
            <i class="fas fa-calculator" style="font-size: 60px; color: #007bff; margin-bottom: 1rem;"></i>
            <h3>bond calculator</h3>
            <p>Calculate your monthly bond payments instantly with our comprehensive bond calculator tool.</p>
            <a href="bond_calculator.php" class="btn">calculate now</a>
         </div>

   </div>

</section>

<!-- services section ends -->

<!-- listings section starts  -->

<section class="listings">

   <h1 class="heading">latest listings</h1>
   <div class="box-container">

      <div class="box">
         <div class="admin">
            <div>
               <p>3 bedroom house in SunnySide</p>
               <span>10-11-2022</span>
            </div>
         </div>
         <div class="thumb">
            <p class="total-images"><i class="far fa-image"></i><span>4</span></p>
            <p class="type"><span>house</span><span>sale</span></p>
            <form action="" method="post" class="save">
               <button type="submit" name="save" class="far fa-heart"></button>
            </form>
            <img src="images/house-img-1.webp" alt="image of house">
         </div>
         <h3 class="name">modern house</h3>
         <p class="location"><i class="fas fa-map-marker-alt"></i><span>Relly st, Sunnyside, Pretoria - 401303</span></p>
         <div class="flex">
            <p><i class="fas fa-bed"></i><span>3</span></p>
            <p><i class="fas fa-bath"></i><span>1</span></p>
            <p><i class="fas fa-maximize"></i><span>750sqft</span></p>
         </div>
         <a href="view_property.php" class="btn">view property</a>
      </div>

      <div class="box">
         <div class="admin">
            <div>
               <p>2 bedroom flat in Pretoria North</p>
               <span>10-11-2022</span>
            </div>
         </div>
         <div class="thumb">
            <p class="total-images"><i class="far fa-image"></i><span>4</span></p>
            <p class="type"><span>flat</span><span>sale</span></p>
            <form action="" method="post" class="save">
               <button type="submit" name="save" class="far fa-heart"></button>
            </form>
            <img src="images/house-img-2.webp" alt="image of flat">
         </div>
         <h3 class="name">luxury flat</h3>
         <p class="location"><i class="fas fa-map-marker-alt"></i><span>Pretoria North - 201303</span></p>
         <div class="flex">
            <p><i class="fas fa-bed"></i><span>2</span></p>
            <p><i class="fas fa-bath"></i><span>1</span></p>
            <p><i class="fas fa-maximize"></i><span>500sqft</span></p>
         </div>
         <a href="view_property.php" class="btn">view property</a>
      </div>

   </div>

</section>

<!-- listings section ends -->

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
         <a href="bond_calculator.php"><span>bond calculator</span></a>
      </div>

      

   </section>
<!-- footer section ends -->

<script src="js/script.js"></script>

</body>
</html>
