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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot | Becodewala</title>
    <link rel="stylesheet" href="bookBot/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container">
        <!-- back button section starts -->
        <div class="back-btn-container" style="padding: 10px; text-align: left;">
            <a href="javascript:history.back()" style="background: #3498db; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; display: inline-block; margin-bottom: 10px; font-size: 14px;">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        <!-- back button section ends -->
        <div class="title">Phele</div>
        <div class="chat" id="chat-output"></div>
        <div class="user-response" id="response-area"></div>
    </div>
    <script src="bookBot/bookbot.js"></script>
</body>
</html>
