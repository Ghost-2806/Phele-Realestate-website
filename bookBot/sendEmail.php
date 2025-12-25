<?php
session_start(); // Start session to access logged-in user info

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get logged-in user's email from session
    $userEmail = isset($_SESSION['user']) ? $_SESSION['user'] : '';
    
    // Get other booking data
    $selectedTime = isset($_POST['selectedTime']) ? htmlspecialchars($_POST['selectedTime']) : '';
    $selectedPrivacy = isset($_POST['selectedPrivacy']) ? htmlspecialchars($_POST['selectedPrivacy']) : '';
    
    // Get user name from database based on email
    $userName = 'Guest User'; // Default name
    if ($userEmail) {
        include '../config.php';
        $query = "SELECT name FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $userEmail);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $userName = $user['name'];
        }
    }

    // Validate required fields
    if (empty($userEmail) || empty($selectedTime)) {
        echo "Error: Please log in to make a booking.";
        exit;
    }

    // Save booking locally as backup
    $booking_content = "
=== NEW BOOKING CONFIRMATION ===
Date: " . date('Y-m-d H:i:s') . "
Customer Name: $userName
Customer Email: $userEmail
Selected Time: $selectedTime
Privacy: $selectedPrivacy
================================

";

    file_put_contents('../booking_confirmations.txt', $booking_content, FILE_APPEND | LOCK_EX);

    // Send email to admin using Formspree
    $admin_data = array(
        'name' => 'Phele Agency Booking System',
        'email' => 'noreply@pheleagency.com',
        'subject' => 'New Property Viewing Booking',
        'message' => "New booking confirmation received:\n\n" .
                    "Customer Name: $userName\n" .
                    "Customer Email: $userEmail\n" .
                    "Selected Time: $selectedTime\n" .
                    "Privacy Setting: $selectedPrivacy\n\n" .
                    "Please contact the customer to confirm the appointment.",
        '_replyto' => $userEmail
    );

    // Send to admin via Formspree
    $admin_result = sendFormspreeEmail('https://formspree.io/f/xrbaraav', $admin_data);

    // Send confirmation email to user
    $user_result = sendUserEmail($userEmail, $userName, $selectedTime, $selectedPrivacy, "None");

    if ($admin_result && $user_result) {
        echo "Booking confirmed! A confirmation email has been sent to $userEmail";
    } else {
        echo "Booking saved successfully! You will be contacted soon at $userEmail";
    }
}

function sendFormspreeEmail($url, $data) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return $httpCode == 200;
}

function sendUserEmail($userEmail, $userName, $selectedTime, $selectedPrivacy, $additionalInfo) {
    // Simple PHP mail for user confirmation
    $to = $userEmail;
    $subject = 'Booking Confirmation - Phele Agency';
    $message = "Dear $userName,\n\n" .
              "Thank you for booking a property viewing with Phele Agency!\n\n" .
              "Booking Details:\n" .
              "• Date & Time: $selectedTime\n" .
              "• Session Type: $selectedPrivacy\n" .
              "• Additional Notes: " . ($additionalInfo ?: 'None') . "\n\n" .
              "Our team will contact you soon to confirm your appointment.\n\n" .
              "Best regards,\n" .
              "Phele Agency Team\n" .
              "Phone: 073 495 8425";
    
    $headers = "From: Phele Agency <noreply@pheleagency.com>\r\n";
    $headers .= "Reply-To: am8693213@gmail.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    return @mail($to, $subject, $message, $headers);
}
?>
