document.addEventListener("DOMContentLoaded", function() {
    const chatOutput = document.getElementById("chat-output");
    const responseArea = document.getElementById("response-area");

    let selectedTime;
    let selectedPrivacy;

    // Initial greeting
    botMessage("Hello! Would you like to book an Appointment?");
    addResponseButtons(["Yes", "No"], handleInitialResponse);

    function handleInitialResponse(response) {
        userMessage(response);
        if (response === "Yes") {
            botMessage("Wonderful! The property selected has these dates and time slots available:");
            addResponseButtons(["October 25th 9:00 AM", "October 29th 12:00 PM", "November 6th 3:00 PM"], handleTimeSelection);
        } else {
            botMessage("Thank you for your time!");
            addResponseButtons(["Home", "Full Listing"], handleNavigation);
        }
    }

    function handleNavigation(option) {
        if (option === "Home") {
            window.location.href = "home.php";
        } else if (option === "Full Listing") {
            window.location.href = "listings.php";
        }
    }

    function handleTimeSelection(time) {
        userMessage(time);
        selectedTime = time;
        botMessage(`You selected ${time}. Would you like the property viewing to be Public or Private?`);
        addResponseButtons(["Public", "Private"], handlePrivacySelection);
    }

    function handlePrivacySelection(privacy) {
        userMessage(privacy);
        selectedPrivacy = privacy;
        botMessage(`You chose a ${privacy} session.`);
        
        // Show booking summary and ask for confirmation
        showBookingSummary();
    }

    function showBookingSummary() {
        botMessage("📋 Booking Summary:");
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📅 Date & Time: ${selectedTime}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">🔒 Session Type: ${selectedPrivacy}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📧 Confirmation will be sent to your registered email</div></div>`;
        
        setTimeout(() => {
            botMessage("Would you like to confirm your booking?");
            addResponseButtons(["✅ Confirm Booking", "❌ Cancel"], handleBookingConfirmation);
        }, 1000);
    }

    function handleBookingConfirmation(response) {
        userMessage(response);
        if (response === "✅ Confirm Booking") {
            confirmBooking();
        } else {
            botMessage("Booking cancelled. Thank you!");
            resetBooking();
        }
    }

    function confirmBooking() {
        // Send only the booking details - email comes from session
        const data = {
            selectedTime: selectedTime,
            selectedPrivacy: selectedPrivacy
        };

        botMessage("⏳ Processing your booking...");

        fetch('bookBot/sendEmail.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(data),
        })
        .then(response => response.text())
        .then(responseText => {
            botMessage("🎉 " + responseText);
            responseArea.innerHTML = "";
            resetBooking();
        })
        .catch(error => {
            botMessage("❌ There was an error processing your booking. Please try again.");
            console.error("Error:", error);
        });
    }

    function resetBooking() {
        selectedTime = null;
        selectedPrivacy = null;
    }

    function userMessage(message) {
        chatOutput.innerHTML += `<div class="message user"><img src="bookBot/avatar.jpg" alt="User" class="user-icon"><div class="text">${message}</div></div>`;
        chatOutput.scrollTop = chatOutput.scrollHeight;
    }

    function botMessage(message) {
        chatOutput.innerHTML += `<div class="message bot"><img src="bookBot/bot.jpg" alt="Bot" class="bot-icon"><div class="text">${message}</div></div>`;
        chatOutput.scrollTop = chatOutput.scrollHeight;
    }

    function addResponseButtons(options, callback) {
        const buttonHTML = `
            <div class="user-response-box">
                ${options.map(option => 
                    `<button class="user-button" onclick="handleButtonClick('${option}')">${option}</button>`
                ).join(" ")}
            </div>
        `;
        responseArea.innerHTML = buttonHTML;

        window.handleButtonClick = function(response) {
            callback(response);
        };
    }
});
