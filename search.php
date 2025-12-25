<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Search Page</title>

  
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
                  <li><a href="logout.php">logout</a></li>
               </ul>
            </li>
         </ul>
      </section>
   </nav>

</header>

<!-- header section ends -->


<!-- search filter section ends -->

<div id="filter-btn" class="fas fa-filter"></div>

<!-- listings section starts  -->

<section class="listings">

   <h1 class="heading">Search Results</h1>

   <div class="box-container">
<div class="housing">
      <div class="box">
         <div class="admin">
            <h3>j</h3>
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
            <img src="images/house-img-1.webp" alt="">
         </div>
         <h3 class="name">modern house</h3>
         <p class="location"><i class="fas fa-map-marker-alt"></i><span>Relly st, Sunnyside, Pretoria - 401303</span></p>
         <div class="flex">
            <p class="rooms"><i class="fas fa-bed"></i><span>3</span></p>
            <p><i class="fas fa-bath"></i><span>1</span></p>
            <p><i class="fas fa-envelope"></i><span>Home for sale(Finance available)</span></p>
         </div>
         <a href="view_property.php" class="btn">view property</a>
      </div>
</div>

<div class="flat">
      <div class="box">
         <div class="admin">
            <h3>j</h3>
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
            <img src="images/house-img-2.webp" alt="">
         </div>
         <h3 class="name">modern flat</h3>
         <p class="location"><i class="fas fa-map-marker-alt"></i><span>Pretoria North, Pretoria - 51303</span></p>
         <div class="flex">
            <p class="rooms"><i class="fas fa-bed"></i><span>2</span></p>
            <p><i class="fas fa-bath"></i><span>1</span></p>
            <p><i class="fas fa-maximize"></i><span>Rental(Monthly)</span></p>
         </div>
         <a href="view_property.php" class="btn">view property</a>
      </div>
</div>

<div class="flat">
      <div class="box">
         <div class="admin">
            <h3>j</h3>
            <div>
               <p>4 bedroom flat in Midrand</p>
               <span>10-11-2022</span>
            </div>
         </div>
         <div class="thumb">
            <p class="total-images"><i class="far fa-image"></i><span>4</span></p>
            <p class="type"><span>flat</span><span>sale</span></p>
            <form action="" method="post" class="save">
               <button type="submit" name="save" class="far fa-heart"></button>
            </form>
            <img src="images/house-img-3.jpg" alt="">
         </div>
         <h3 class="name">modern flat</h3>
         <p class="location"><i class="fas fa-map-marker-alt"></i><span>Midridge park, Midrand, Guetang - 366203</span></p>
         <div class="flex">
            <p class="rooms"><i class="fas fa-bed"></i><span>4</span></p>
            <p><i class="fas fa-bath"></i><span>2</span></p>
            <p><i class="fas fa-maximize"></i><span>Rental(Monthly)</span></p>
         </div>
         <a href="view_property.php" class="btn">view property</a>
      </div>
</div>

<div class="appartment">

      <div class="box">
         <div class="admin">
            <h3>j</h3>
            <div>
               <p>Shameez P. Didhe</p>
               <span>10-11-2022</span>
            </div>
         </div>
         <div class="thumb">
            <p class="total-images"><i class="far fa-image"></i><span>4</span></p>
            <p class="type"><span>Appartment</span><span>sale</span></p>
            <form action="" method="post" class="save">
               <button type="submit" name="save" class="far fa-heart"></button>
            </form>
            <img src="images/house-img-4.webp" alt="">
         </div>
         <h3 class="name">modern appartment</h3>
         <p class="location"><i class="fas fa-map-marker-alt"></i><span>Moreleta park, Pretoria East, Pretoria  - 21303</span></p>
         <div class="flex">
            <p class="rooms"><i class="fas fa-bed"></i><span>3</span></p>
            <p><i class="fas fa-bath"></i><span>1</span></p>
            <p><i class="fas fa-maximize"></i><span>Rental(Annual)</span></p>
         </div>
         <a href="view_property.php" class="btn">view property</a>
      </div>
</div>


      <div class="box">
         <div class="admin">
            <h3>j</h3>
            <div>
               <p>Carmin Gupta</p>
               <span>10-11-2022</span>
            </div>
         </div>
         <div class="thumb">
            <p class="total-images"><i class="far fa-image"></i><span>4</span></p>
            <p class="type"><span>Appartment</span><span>sale</span></p>
            <form action="" method="post" class="save">
               <button type="submit" name="save" class="far fa-heart"></button>
            </form>
            <img src="images/house-img-5.webp" alt="">
         </div>
         <h3 class="name">modern appartment</h3>
         <p class="location"><i class="fas fa-map-marker-alt"></i><span>Rustenburg, North West</span></p>
         <div class="flex">
            <p class="rooms"><i class="fas fa-bed"></i><span>3</span></p>
            <p><i class="fas fa-bath"></i><span>2</span></p>
            <p><i class="fas fa-maximize"></i><span>Rental(Annual)</span></p>
         </div>
         <a href="view_property.php" class="btn">view property</a>
      </div>

      <div class="box">
         <div class="admin">
            <h3>j</h3>
            <div>
               <p>john deo</p>
               <span>10-11-2022</span>
            </div>
         </div>
         <div class="thumb">
            <p class="total-images"><i class="far fa-image"></i><span>4</span></p>
            <p class="type"><span>Appartment</span><span>sale</span></p>
            <form action="" method="post" class="save">
               <button type="submit" name="save" class="far fa-heart"></button>
            </form>
            <img src="images/house-img-6.webp" alt="">
         </div>
         <h3 class="name">modern appartment</h3>
         <p class="location"><i class="fas fa-map-marker-alt"></i><span>Mooikloof Ridge, Pretoria East, Pretoria - 401303</span></p>
         <div class="flex">
            <p class="rooms"><i class="fas fa-bed"></i><span>3</span></p>
            <p><i class="fas fa-bath"></i><span>2</span></p>
            <p><i class="fas fa-maximize"></i><span>Rental(Annual)</span></p>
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
      </div>

      

   </section>

   <div class="credit">PHELE AGENCY</div>

</footer>
<!-- footer section ends -->


<!-- custom js file link  -->
<script>
   // Function to get URL parameters
   function getQueryParams() {
       let params = {};
       window.location.search.substr(1).split("&").forEach(function(item) {
           let [key, value] = item.split("=");
           params[key] = decodeURIComponent(value);
       });
       return params;
   }

   // Function to filter listings based on parameters
   function filterListings() {
       let params = getQueryParams();

       let listings = document.querySelectorAll('.box-container .box');
       listings.forEach(function(listing) {
           let location = listing.querySelector('.location span').textContent.toLowerCase();
           let type = listing.querySelector('.type span:first-child').textContent.toLowerCase();
           let paymentPlan = listing.querySelector('.type span:last-child').textContent.toLowerCase();
           let rooms = parseInt(listing.querySelector('.rooms span').textContent);  // Rooms count as number

           // Convert user's room preference to a number
           let selectedRooms = params.bhk ? parseInt(params.bhk) : 0;

           let matchesLocation = params.location ? location.includes(params.location.toLowerCase()) : true;
           let matchesType = params.type ? type.includes(params.type.toLowerCase()) : true;
           let matchesRooms = selectedRooms ? rooms >= selectedRooms : true;  // Greater than or equal to
           let matchesPayment = params["Payment Plan"] ? paymentPlan.includes(params["Payment Plan"].toLowerCase()) : true;

           if (matchesLocation && matchesType && matchesRooms && matchesPayment) {
               listing.style.display = 'block';  // Show matching listing
           } else {
               listing.style.display = 'none';   // Hide non-matching listing
           }
       });
   }

   // Call the filter function on page load
   window.onload = function() {
       filterListings();
   };
</script>


</body>
</html>