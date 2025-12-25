<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact Messages - Phele Agency Admin</title>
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
      .message-box {
         background: #f8f9fa;
         border: 1px solid #dee2e6;
         border-radius: 8px;
         padding: 1.5rem;
         margin-bottom: 1.5rem;
         border-left: 4px solid #007bff;
      }
      .message-header {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
         gap: 1rem;
         margin-bottom: 1rem;
         font-size: 0.9rem;
         color: #6c757d;
      }
      .message-content {
         background: white;
         padding: 1rem;
         border-radius: 5px;
         border: 1px solid #e9ecef;
         white-space: pre-wrap;
         font-family: inherit;
      }
      .no-messages {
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
   </style>
</head>
<body>
   <div class="admin-container">
      <a href="home.php" class="back-btn">← Back to Website</a>
      <button onclick="location.reload()" class="refresh-btn">🔄 Refresh</button>
      
      <h1>Contact Form Messages</h1>
      
      <?php
      $messages_file = 'contact_messages.txt';
      
      if (file_exists($messages_file) && filesize($messages_file) > 0) {
         $content = file_get_contents($messages_file);
         $messages = explode('=== NEW CONTACT FORM MESSAGE ===', $content);
         
         // Remove empty first element
         array_shift($messages);
         
         if (!empty($messages)) {
            echo "<p><strong>" . count($messages) . " messages received</strong></p>";
            
            // Reverse to show newest first
            $messages = array_reverse($messages);
            
            foreach ($messages as $index => $message) {
               if (trim($message)) {
                  echo "<div class='message-box'>";
                  echo "<h3>Message #" . ($index + 1) . "</h3>";
                  
                  // Parse message content
                  $lines = explode("\n", trim($message));
                  $date = '';
                  $name = '';
                  $email = '';
                  $phone = '';
                  $msg_content = '';
                  $capturing_message = false;
                  
                  foreach ($lines as $line) {
                     $line = trim($line);
                     if (strpos($line, 'Date:') === 0) {
                        $date = substr($line, 5);
                     } elseif (strpos($line, 'Name:') === 0) {
                        $name = substr($line, 5);
                     } elseif (strpos($line, 'Email:') === 0) {
                        $email = substr($line, 6);
                     } elseif (strpos($line, 'Phone:') === 0) {
                        $phone = substr($line, 6);
                     } elseif ($line === 'Message:') {
                        $capturing_message = true;
                     } elseif ($capturing_message && $line !== '================================') {
                        $msg_content .= $line . "\n";
                     }
                  }
                  
                  echo "<div class='message-header'>";
                  echo "<div><strong>Date:</strong> " . htmlspecialchars($date) . "</div>";
                  echo "<div><strong>Name:</strong> " . htmlspecialchars($name) . "</div>";
                  echo "<div><strong>Email:</strong> <a href='mailto:" . htmlspecialchars($email) . "'>" . htmlspecialchars($email) . "</a></div>";
                  echo "<div><strong>Phone:</strong> <a href='tel:" . htmlspecialchars($phone) . "'>" . htmlspecialchars($phone) . "</a></div>";
                  echo "</div>";
                  
                  echo "<div><strong>Message:</strong></div>";
                  echo "<div class='message-content'>" . htmlspecialchars(trim($msg_content)) . "</div>";
                  echo "</div>";
               }
            }
         } else {
            echo "<div class='no-messages'>No messages found.</div>";
         }
      } else {
         echo "<div class='no-messages'>No contact messages yet. Messages will appear here when users submit the contact form.</div>";
      }
      ?>
   </div>
</body>
</html>
