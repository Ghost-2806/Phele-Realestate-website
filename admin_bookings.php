<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Booking Confirmations - Phele Agency Admin</title>
   <link rel="stylesheet" href="css/style.css">
   <style>
      .admin-container {
         max-width: 1200px;
         margin: 2rem auto;
         padding: 2rem;
         background: white;
         border-radius: 10px;
         box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      }
      .booking-box {
         background: #e8f5e8;
         border: 1px solid #c3e6cb;
         border-radius: 8px;
         padding: 1.5rem;
         margin-bottom: 1.5rem;
         border-left: 4px solid #28a745;
      }
      .booking-header {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
         gap: 1rem;
         margin-bottom: 1rem;
         font-size: 0.9rem;
      }
      .booking-details {
         background: white;
         padding: 1rem;
         border-radius: 5px;
         border: 1px solid #e9ecef;
         margin-top: 1rem;
      }
      .no-bookings {
         text-align: center;
         color: #6c757d;
         font-style: italic;
         padding: 2rem;
      }
      .back-btn {
         display: inline-block;
         background: #007bff;
         color: white;
         padding: 0.5rem 1rem;
         text-decoration: none;
         border-radius: 5px;
         margin-bottom: 2rem;
      }
      .back-btn:hover {
         background: #0056b3;
         color: white;
      }
      .refresh-btn {
         background: #28a745;
         color: white;
         padding: 0.5rem 1rem;
         border: none;
         border-radius: 5px;
         cursor: pointer;
         margin-left: 1rem;
      }
      .refresh-btn:hover {
         background: #218838;
      }
      .status-confirmed {
         color: #28a745;
         font-weight: bold;
      }
      .customer-email {
         color: #007bff;
         text-decoration: none;
      }
      .customer-email:hover {
         text-decoration: underline;
      }
   </style>
</head>
<body>
   <div class="admin-container">
      <a href="home.php" class="back-btn">← Back to Website</a>
      <button onclick="location.reload()" class="refresh-btn">🔄 Refresh</button>
      
      <h1>Property Viewing Bookings</h1>
      
      <?php
      $bookings_file = 'booking_confirmations.txt';
      
      if (file_exists($bookings_file) && filesize($bookings_file) > 0) {
         $content = file_get_contents($bookings_file);
         $bookings = explode('=== NEW BOOKING CONFIRMATION ===', $content);
         
         // Remove empty first element
         array_shift($bookings);
         
         if (!empty($bookings)) {
            echo "<p><strong>" . count($bookings) . " bookings received</strong></p>";
            
            // Reverse to show newest first
            $bookings = array_reverse($bookings);
            
            foreach ($bookings as $index => $booking) {
               if (trim($booking)) {
                  echo "<div class='booking-box'>";
                  echo "<h3>🏠 Booking #" . ($index + 1) . " <span class='status-confirmed'>✓ CONFIRMED</span></h3>";
                  
                  // Parse booking content
                  $lines = explode("\n", trim($booking));
                  $date = '';
                  $name = '';
                  $email = '';
                  $selectedTime = '';
                  $privacy = '';
                  $additionalInfo = '';
                  
                  foreach ($lines as $line) {
                     $line = trim($line);
                     if (strpos($line, 'Date:') === 0) {
                        $date = substr($line, 5);
                     } elseif (strpos($line, 'Customer Name:') === 0) {
                        $name = substr($line, 14);
                     } elseif (strpos($line, 'Customer Email:') === 0) {
                        $email = substr($line, 15);
                     } elseif (strpos($line, 'Selected Time:') === 0) {
                        $selectedTime = substr($line, 14);
                     } elseif (strpos($line, 'Privacy:') === 0) {
                        $privacy = substr($line, 8);
                     } elseif (strpos($line, 'Additional Info:') === 0) {
                        $additionalInfo = substr($line, 16);
                     }
                  }
                  
                  echo "<div class='booking-header'>";
                  echo "<div><strong>📅 Booking Date:</strong> " . htmlspecialchars($date) . "</div>";
                  echo "<div><strong>👤 Customer:</strong> " . htmlspecialchars($name) . "</div>";
                  echo "<div><strong>📧 Email:</strong> <a href='mailto:" . htmlspecialchars($email) . "' class='customer-email'>" . htmlspecialchars($email) . "</a></div>";
                  echo "</div>";
                  
                  echo "<div class='booking-details'>";
                  echo "<div><strong>🕒 Appointment Time:</strong> " . htmlspecialchars($selectedTime) . "</div>";
                  echo "<div><strong>👥 Session Type:</strong> " . htmlspecialchars($privacy) . "</div>";
                  if ($additionalInfo && $additionalInfo !== 'None') {
                     echo "<div><strong>📝 Additional Notes:</strong> " . htmlspecialchars($additionalInfo) . "</div>";
                  }
                  echo "</div>";
                  
                  echo "<div style='margin-top: 1rem; font-size: 0.9rem; color: #6c757d;'>";
                  echo "<i>💌 Customer confirmation email sent automatically</i>";
                  echo "</div>";
                  
                  echo "</div>";
               }
            }
         } else {
            echo "<div class='no-bookings'>No bookings found.</div>";
         }
      } else {
         echo "<div class='no-bookings'>No property viewing bookings yet. Bookings will appear here when customers confirm appointments through the chatbot.</div>";
      }
      ?>
   </div>
</body>
</html>
