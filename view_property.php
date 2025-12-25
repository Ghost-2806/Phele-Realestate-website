<?php
session_start();

// Check if user is logged in, if not redirect to login page
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>View Property</title>

   
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <!-- custom css file link  -->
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
               <li><a href="listings.php"><i class="fas fa-arrow-left"></i> Back</a></li>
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

<!-- view property section starts  -->


<?php
$properties = [
  1 => [
    'name' => 'modern house',
    'location' => 'Relly st, Sunnyside, Pretoria - 401303',
    'price' => 'R1,500,000',
    'owner' => 'Aadil',
    'phone' => '073 495 8425',
    'type' => 'house',
    'status' => 'sale',
    'date' => '10-11-2022',
    'rooms' => '3',
    'bathroom' => '1',
    'area' => '750sqft',
    'img' => 'images/house-img-1.webp',
    'description' => 'A modern 3 bedroom house in Sunnyside, Pretoria.'
  ],
  2 => [
    'name' => 'luxury flat',
    'location' => 'Pretoria North, Pretoria - 51303',
    'price' => 'R950,000',
    'owner' => 'Aadil',
    'phone' => '073 495 8425',
    'type' => 'flat',
    'status' => 'sale',
    'date' => '10-11-2022',
    'rooms' => '2',
    'bathroom' => '1',
    'area' => '200sqft',
    'img' => 'images/house-img-2.webp',
    'description' => 'A luxury 2 bedroom flat in Pretoria North.'
  ],
  3 => [
    'name' => 'modern flat',
    'location' => 'Midridge park, Midrand, Guetang - 366203',
    'price' => 'R1,200,000',
    'owner' => 'Aadil',
    'phone' => '073 495 8425',
    'type' => 'flat',
    'status' => 'sale',
    'date' => '10-11-2022',
    'rooms' => '4',
    'bathroom' => '2',
    'area' => '550sqft',
    'img' => 'images/house-img-3.jpg',
    'description' => 'A spacious 4 bedroom flat in Midrand.'
  ],
  4 => [
    'name' => 'modern appartment',
    'location' => 'Moreleta park, Pretoria East, Pretoria  - 21303',
    'price' => 'R1,100,000',
    'owner' => 'Aadil',
    'phone' => '073 495 8425',
    'type' => 'Appartment',
    'status' => 'sale',
    'date' => '10-11-2022',
    'rooms' => '3',
    'bathroom' => '1',
    'area' => '450sqft',
    'img' => 'images/house-img-4.webp',
    'description' => 'A modern appartment in Moreleta park.'
  ],
  5 => [
    'name' => 'modern flats and appartments',
    'location' => 'Mmabatho Mafikeng Unit 3',
    'price' => 'R1,300,000',
    'owner' => 'Aadil',
    'phone' => '073 495 8425',
    'type' => 'flat',
    'status' => 'sale',
    'date' => '10-11-2022',
    'rooms' => '3',
    'bathroom' => '2',
    'area' => '750sqft',
    'img' => 'images/house-img-5.webp',
    'description' => 'Modern flats and appartments in Mmabatho Mafikeng.'
  ],
  6 => [
    'name' => 'modern appartment',
    'location' => 'Mooikloof Ridge, Pretoria East, Pretoria - 401303',
    'price' => 'R1,250,000',
    'owner' => 'Aadil',
    'phone' => '073 495 8425',
    'type' => 'Appartment',
    'status' => 'sale',
    'date' => '10-11-2022',
    'rooms' => '3',
    'bathroom' => '2',
    'area' => '750sqft',
    'img' => 'images/house-img-6.webp',
    'description' => 'Modern appartment in Mooikloof Ridge.'
  ],
];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$property = isset($properties[$id]) ? $properties[$id] : $properties[1];
?>
<section class="view-property">
<div class="details">
      <div class="thumb">
         <div class="big-image">
            <img src="<?php echo $property['img']; ?>" alt="">
         </div>
      </div>
      <h3 class="name"><?php echo $property['name']; ?></h3>
      <p class="location"><i class="fas fa-map-marker-alt"></i><span><?php echo $property['location']; ?></span></p>
      <div class="info">
         <p><i class="fas fa-tag"></i><span><?php echo $property['price']; ?></span></p>
         <p><i class="fas fa-user"></i><span><?php echo $property['owner']; ?></span></p>
         <p><i class="fas fa-phone"></i><a href="tel:<?php echo $property['phone']; ?>"><?php echo $property['phone']; ?></a></p>
         <p><i class="fas fa-building"></i><span><?php echo $property['type']; ?></span></p>
         <p><i class="fas fa-house"></i><span><?php echo $property['status']; ?></span></p>
         <p><i class="fas fa-calendar"></i><span><?php echo $property['date']; ?></span></p>
      </div>
      <h3 class="title">details</h3>
      <div class="flex">
         <div class="box">
            <p><i>rooms :</i><span><?php echo $property['rooms']; ?></span></p>
            <p><i>bedroom :</i><span><?php echo $property['rooms']; ?></span></p>
            <p><i>bathroom :</i><span><?php echo $property['bathroom']; ?></span></p>
         </div>
         <div class="box">
            <p><i>carpet area :</i><span><?php echo $property['area']; ?></span></p>
         </div>
      </div>
      <h3 class="title">description</h3>
      <p class="description"><?php echo $property['description']; ?></p>
      <form action="bookBot.php" method="">
         <input type="submit" value="Book Property Viewing" class="inline-btn">
      </form>
   </div>
</section>

<!-- view property section ends -->

<!-- bond calculator widget starts -->
<section class="view-property" style="background: #f8f9fa;">
   <h1 class="heading">Bond Calculator</h1>
   <div class="details" style="max-width: 800px;">
      <div class="box" style="background: white; padding: 2rem; border-radius: 10px;">
         <h3 style="margin-bottom: 1.5rem; color: #333;">
            <i class="fas fa-calculator"></i> Calculate Your Monthly Bond Payment
         </h3>
         
         <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
               <div style="margin-bottom: 1rem;">
                  <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Property Price (R)</label>
                  <input type="number" id="miniPropertyPrice" value="1500000" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 5px;">
               </div>
               
               <div style="margin-bottom: 1rem;">
                  <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Deposit (%)</label>
                  <select id="miniDepositPercent" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 5px;">
                     <option value="0">0% - No Deposit</option>
                     <option value="10" selected>10% - Recommended</option>
                     <option value="20">20%</option>
                     <option value="30">30%</option>
                  </select>
               </div>
               
               <div style="margin-bottom: 1rem;">
                  <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Interest Rate (%)</label>
                  <input type="number" id="miniInterestRate" value="11.5" step="0.1" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 5px;">
               </div>
               
               <div style="margin-bottom: 1rem;">
                  <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Loan Term</label>
                  <select id="miniLoanTerm" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 5px;">
                     <option value="20" selected>20 Years</option>
                     <option value="25">25 Years</option>
                     <option value="30">30 Years</option>
                  </select>
               </div>
            </div>
            
            <div style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; padding: 2rem; border-radius: 10px;">
               <div style="margin-bottom: 1.5rem;">
                  <div style="font-size: 14px; opacity: 0.9;">Monthly Bond Payment</div>
                  <div style="font-size: 28px; font-weight: bold;" id="miniMonthlyPayment">R 0</div>
               </div>
               
               <div style="margin-bottom: 1rem;">
                  <div style="font-size: 12px; opacity: 0.8;">Deposit Required</div>
                  <div style="font-size: 18px;" id="miniDepositAmount">R 0</div>
               </div>
               
               <div style="margin-bottom: 1rem;">
                  <div style="font-size: 12px; opacity: 0.8;">Loan Amount</div>
                  <div style="font-size: 18px;" id="miniLoanAmount">R 0</div>
               </div>
               
               <div style="margin-bottom: 1.5rem;">
                  <div style="font-size: 12px; opacity: 0.8;">Total Interest</div>
                  <div style="font-size: 16px;" id="miniTotalInterest">R 0</div>
               </div>
               
               <a href="bond_calculator.php" style="display: block; background: rgba(255,255,255,0.2); color: white; text-align: center; padding: 10px; border-radius: 5px; text-decoration: none;">
                  <i class="fas fa-external-link-alt"></i> Full Calculator
               </a>
            </div>
         </div>
      </div>
   </div>
</section>

<script>
function miniCalculateBond() {
    const propertyPrice = parseFloat(document.getElementById('miniPropertyPrice').value) || 0;
    const depositPercent = parseFloat(document.getElementById('miniDepositPercent').value) || 0;
    const interestRate = parseFloat(document.getElementById('miniInterestRate').value) || 0;
    const loanTermYears = parseInt(document.getElementById('miniLoanTerm').value) || 20;
    
    const depositAmount = (propertyPrice * depositPercent) / 100;
    const loanAmount = propertyPrice - depositAmount;
    
    if (loanAmount <= 0) {
        document.getElementById('miniMonthlyPayment').textContent = 'R 0';
        document.getElementById('miniDepositAmount').textContent = formatMiniCurrency(depositAmount);
        document.getElementById('miniLoanAmount').textContent = 'R 0';
        document.getElementById('miniTotalInterest').textContent = 'R 0';
        return;
    }
    
    const monthlyRate = (interestRate / 100) / 12;
    const totalPayments = loanTermYears * 12;
    
    let monthlyPayment = 0;
    if (monthlyRate > 0) {
        monthlyPayment = loanAmount * (monthlyRate * Math.pow(1 + monthlyRate, totalPayments)) / 
                        (Math.pow(1 + monthlyRate, totalPayments) - 1);
    } else {
        monthlyPayment = loanAmount / totalPayments;
    }
    
    const totalPaid = monthlyPayment * totalPayments;
    const totalInterest = totalPaid - loanAmount;
    
    document.getElementById('miniMonthlyPayment').textContent = formatMiniCurrency(monthlyPayment);
    document.getElementById('miniDepositAmount').textContent = formatMiniCurrency(depositAmount);
    document.getElementById('miniLoanAmount').textContent = formatMiniCurrency(loanAmount);
    document.getElementById('miniTotalInterest').textContent = formatMiniCurrency(totalInterest);
}

function formatMiniCurrency(amount) {
    return 'R ' + amount.toLocaleString('en-ZA', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

// Add event listeners for mini calculator
document.getElementById('miniPropertyPrice').addEventListener('input', miniCalculateBond);
document.getElementById('miniDepositPercent').addEventListener('change', miniCalculateBond);
document.getElementById('miniInterestRate').addEventListener('input', miniCalculateBond);
document.getElementById('miniLoanTerm').addEventListener('change', miniCalculateBond);

// Calculate on page load
miniCalculateBond();
</script>

<!-- bond calculator widget ends -->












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