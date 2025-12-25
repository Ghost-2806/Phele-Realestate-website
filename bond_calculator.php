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
   <title>Bond Calculator - Phele Agency</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
   
   <style>
      .calculator-container {
         max-width: 1000px;
         margin: 2rem auto;
         padding: 2rem;
         background: white;
         border-radius: 15px;
         box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      }
      
      .calculator-grid {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 3rem;
         margin-top: 2rem;
      }
      
      .input-section {
         background: #f8f9fa;
         padding: 2rem;
         border-radius: 10px;
      }
      
      .results-section {
         background: linear-gradient(135deg, #007bff, #0056b3);
         color: white;
         padding: 2rem;
         border-radius: 10px;
      }
      
      .form-group {
         margin-bottom: 1.5rem;
      }
      
      .form-group label {
         display: block;
         margin-bottom: 0.5rem;
         font-weight: 600;
         color: #333;
      }
      
      .form-group input, .form-group select {
         width: 100%;
         padding: 12px;
         border: 2px solid #e9ecef;
         border-radius: 8px;
         font-size: 16px;
         transition: border-color 0.3s;
      }
      
      .form-group input:focus, .form-group select:focus {
         outline: none;
         border-color: #007bff;
      }
      
      .range-container {
         margin-top: 1rem;
      }
      
      .range-input {
         width: 100%;
         height: 8px;
         border-radius: 5px;
         background: #ddd;
         outline: none;
         -webkit-appearance: none;
      }
      
      .range-input::-webkit-slider-thumb {
         -webkit-appearance: none;
         appearance: none;
         width: 20px;
         height: 20px;
         border-radius: 50%;
         background: #007bff;
         cursor: pointer;
      }
      
      .result-item {
         background: rgba(255,255,255,0.1);
         padding: 1rem;
         border-radius: 8px;
         margin-bottom: 1rem;
         border-left: 4px solid #fff;
      }
      
      .result-label {
         font-size: 14px;
         opacity: 0.9;
         margin-bottom: 0.5rem;
      }
      
      .result-value {
         font-size: 24px;
         font-weight: bold;
      }
      
      .breakdown-table {
         width: 100%;
         margin-top: 1.5rem;
         border-collapse: collapse;
      }
      
      .breakdown-table th,
      .breakdown-table td {
         padding: 0.75rem;
         text-align: left;
         border-bottom: 1px solid rgba(255,255,255,0.2);
      }
      
      .breakdown-table th {
         font-weight: 600;
         opacity: 0.9;
      }
      
      .calculate-btn {
         width: 100%;
         background: #007bff;
         color: white;
         border: none;
         padding: 15px;
         border-radius: 8px;
         font-size: 16px;
         font-weight: 600;
         cursor: pointer;
         transition: background 0.3s;
      }
      
      .calculate-btn:hover {
         background: #0056b3;
      }
      
      @media (max-width: 768px) {
         .calculator-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
         }
         
         .calculator-container {
            margin: 1rem;
            padding: 1rem;
         }
      }
   </style>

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

         <div class="navbar-container">
            <div class="user">
               <i class="fas fa-user"></i>
               <span>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></span>
            </div>
         </div>

         <ul>
            <li><a href="home.php">home</a></li>
            <li><a href="about.php">about</a></li>
            <li><a href="contact.php">contact</a></li>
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

<section class="calculator-container">
   <h1 style="text-align: center; color: #333; margin-bottom: 1rem;">
      <i class="fas fa-calculator" style="color: #007bff;"></i>
      Bond Calculator
   </h1>
   <p style="text-align: center; color: #666; margin-bottom: 2rem;">
      Calculate your monthly bond payments and total loan costs with our comprehensive calculator
   </p>

   <div class="calculator-grid">
      <div class="input-section">
         <h3 style="margin-bottom: 1.5rem; color: #333;">
            <i class="fas fa-home"></i> Property Details
         </h3>
         
         <div class="form-group">
            <label for="propertyPrice">Property Price (R)</label>
            <input type="number" id="propertyPrice" value="1500000" min="100000" max="50000000">
            <div class="range-container">
               <input type="range" id="priceRange" class="range-input" min="100000" max="5000000" value="1500000" step="10000">
            </div>
         </div>

         <div class="form-group">
            <label for="deposit">Deposit Amount (R)</label>
            <input type="number" id="deposit" value="150000" min="0">
            <div class="range-container">
               <input type="range" id="depositRange" class="range-input" min="0" max="1000000" value="150000" step="5000">
            </div>
         </div>

         <div class="form-group">
            <label for="depositPercent">Or Deposit Percentage (%)</label>
            <select id="depositPercent">
               <option value="0">0% - No Deposit</option>
               <option value="5">5% - Minimum Deposit</option>
               <option value="10" selected>10% - Recommended</option>
               <option value="15">15%</option>
               <option value="20">20%</option>
               <option value="25">25%</option>
               <option value="30">30%</option>
            </select>
         </div>

         <div class="form-group">
            <label for="interestRate">Interest Rate (% per annum)</label>
            <input type="number" id="interestRate" value="11.5" min="5" max="25" step="0.1">
            <div class="range-container">
               <input type="range" id="rateRange" class="range-input" min="5" max="20" value="11.5" step="0.1">
            </div>
         </div>

         <div class="form-group">
            <label for="loanTerm">Loan Term (Years)</label>
            <select id="loanTerm">
               <option value="15">15 Years</option>
               <option value="20" selected>20 Years</option>
               <option value="25">25 Years</option>
               <option value="30">30 Years</option>
            </select>
         </div>

         <button class="calculate-btn" onclick="calculateBond()">
            <i class="fas fa-calculator"></i> Calculate Bond
         </button>
      </div>

      <div class="results-section">
         <h3 style="margin-bottom: 1.5rem;">
            <i class="fas fa-chart-line"></i> Calculation Results
         </h3>

         <div class="result-item">
            <div class="result-label">Monthly Bond Payment</div>
            <div class="result-value" id="monthlyPayment">R 0</div>
         </div>

         <div class="result-item">
            <div class="result-label">Loan Amount (After Deposit)</div>
            <div class="result-value" id="loanAmount">R 0</div>
         </div>

         <div class="result-item">
            <div class="result-label">Total Interest Over Loan Period</div>
            <div class="result-value" id="totalInterest">R 0</div>
         </div>

         <div class="result-item">
            <div class="result-label">Total Amount Payable</div>
            <div class="result-value" id="totalPayable">R 0</div>
         </div>

         <h4 style="margin-top: 2rem; margin-bottom: 1rem;">Cost Breakdown</h4>
         <table class="breakdown-table">
            <tr>
               <th>Component</th>
               <th>Amount</th>
            </tr>
            <tr>
               <td>Property Price</td>
               <td id="breakdownPrice">R 0</td>
            </tr>
            <tr>
               <td>Deposit</td>
               <td id="breakdownDeposit">R 0</td>
            </tr>
            <tr>
               <td>Loan Amount</td>
               <td id="breakdownLoan">R 0</td>
            </tr>
            <tr>
               <td>Total Interest</td>
               <td id="breakdownInterest">R 0</td>
            </tr>
            <tr style="font-weight: bold; border-top: 2px solid white;">
               <td>Total Cost</td>
               <td id="breakdownTotal">R 0</td>
            </tr>
         </table>
      </div>
   </div>
</section>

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

   <div class="credit">&copy; copyright @ 2022 by <span>mr. web designer</span> | all rights reserved!</div>

</footer>

<!-- footer section ends -->

<script>
// Sync sliders with input fields
document.getElementById('priceRange').addEventListener('input', function() {
    document.getElementById('propertyPrice').value = this.value;
    calculateBond();
});

document.getElementById('propertyPrice').addEventListener('input', function() {
    document.getElementById('priceRange').value = this.value;
    calculateBond();
});

document.getElementById('depositRange').addEventListener('input', function() {
    document.getElementById('deposit').value = this.value;
    calculateBond();
});

document.getElementById('deposit').addEventListener('input', function() {
    document.getElementById('depositRange').value = this.value;
    calculateBond();
});

document.getElementById('rateRange').addEventListener('input', function() {
    document.getElementById('interestRate').value = this.value;
    calculateBond();
});

document.getElementById('interestRate').addEventListener('input', function() {
    document.getElementById('rateRange').value = this.value;
    calculateBond();
});

// Handle deposit percentage selection
document.getElementById('depositPercent').addEventListener('change', function() {
    const propertyPrice = parseFloat(document.getElementById('propertyPrice').value) || 0;
    const depositPercent = parseFloat(this.value) || 0;
    const depositAmount = (propertyPrice * depositPercent) / 100;
    
    document.getElementById('deposit').value = depositAmount;
    document.getElementById('depositRange').value = depositAmount;
    calculateBond();
});

// Auto-calculate when values change
document.getElementById('loanTerm').addEventListener('change', calculateBond);

function formatCurrency(amount) {
    return 'R ' + amount.toLocaleString('en-ZA', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

function calculateBond() {
    // Get input values
    const propertyPrice = parseFloat(document.getElementById('propertyPrice').value) || 0;
    const deposit = parseFloat(document.getElementById('deposit').value) || 0;
    const interestRate = parseFloat(document.getElementById('interestRate').value) || 0;
    const loanTermYears = parseInt(document.getElementById('loanTerm').value) || 20;
    
    // Calculate loan amount
    const loanAmount = propertyPrice - deposit;
    
    if (loanAmount <= 0) {
        // If no loan needed
        document.getElementById('monthlyPayment').textContent = 'R 0';
        document.getElementById('loanAmount').textContent = 'R 0';
        document.getElementById('totalInterest').textContent = 'R 0';
        document.getElementById('totalPayable').textContent = formatCurrency(propertyPrice);
        return;
    }
    
    // Convert to monthly values
    const monthlyRate = (interestRate / 100) / 12;
    const totalPayments = loanTermYears * 12;
    
    // Calculate monthly payment using loan formula
    let monthlyPayment = 0;
    if (monthlyRate > 0) {
        monthlyPayment = loanAmount * (monthlyRate * Math.pow(1 + monthlyRate, totalPayments)) / 
                        (Math.pow(1 + monthlyRate, totalPayments) - 1);
    } else {
        monthlyPayment = loanAmount / totalPayments;
    }
    
    // Calculate totals
    const totalPaid = monthlyPayment * totalPayments;
    const totalInterest = totalPaid - loanAmount;
    const totalCost = propertyPrice + totalInterest;
    
    // Update display
    document.getElementById('monthlyPayment').textContent = formatCurrency(monthlyPayment);
    document.getElementById('loanAmount').textContent = formatCurrency(loanAmount);
    document.getElementById('totalInterest').textContent = formatCurrency(totalInterest);
    document.getElementById('totalPayable').textContent = formatCurrency(totalPaid + deposit);
    
    // Update breakdown table
    document.getElementById('breakdownPrice').textContent = formatCurrency(propertyPrice);
    document.getElementById('breakdownDeposit').textContent = formatCurrency(deposit);
    document.getElementById('breakdownLoan').textContent = formatCurrency(loanAmount);
    document.getElementById('breakdownInterest').textContent = formatCurrency(totalInterest);
    document.getElementById('breakdownTotal').textContent = formatCurrency(totalCost);
}

// Calculate on page load
calculateBond();
</script>

<script src="js/script.js"></script>

</body>
</html>
