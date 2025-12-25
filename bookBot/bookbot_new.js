document.addEventListener("DOMContentLoaded", function() {
    const chatOutput = document.getElementById("chat-output");
    const responseArea = document.getElementById("response-area");

    let userResponses = [];
    let selectedTime;
    let selectedPrivacy;
    let additionalInfo;
    let userEmail;
    let userName;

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
        askForAdditionalInfo();
    }

    function askForAdditionalInfo() {
        botMessage("Is there anything you would like to add?");
        addResponseButtons(["Yes", "No"], handleAdditionalInfoResponse);
    }

    function handleAdditionalInfoResponse(response) {
        userMessage(response);
        if (response === "Yes") {
            responseArea.innerHTML = `
                <div class="user-response-box">
                    <input type="text" id="additional-info" placeholder="Enter additional information here..." style="width: 100%;" />
                    <button class="user-button" onclick="submitInfo()">Add</button>
                </div>
            `;
        } else {
            additionalInfo = "None";
            // ALWAYS ASK FOR EMAIL - NO EXCEPTIONS
            askForEmail();
        }
    }

    window.submitInfo = function() {
        additionalInfo = document.getElementById("additional-info").value || "None";
        userMessage(additionalInfo);
        botMessage("Thank you for your response!");
        // ALWAYS ASK FOR EMAIL - NO EXCEPTIONS
        askForEmail();
    };

    function askForEmail() {
        botMessage("📧 To complete your booking, please provide your contact details:");
        responseArea.innerHTML = `
            <div class="user-response-box" style="background: #f0f8ff; padding: 20px; border-radius: 10px; border: 2px solid #007bff;">
                <h4 style="color: #007bff; margin-bottom: 15px;">📧 Contact Information Required</h4>
                <input type="text" id="user-name" placeholder="👤 Your full name..." style="width: 100%; margin-bottom: 15px; padding: 12px; border: 2px solid #007bff; border-radius: 5px; font-size: 16px;" />
                <input type="email" id="user-email" placeholder="📧 Your email address..." style="width: 100%; margin-bottom: 15px; padding: 12px; border: 2px solid #007bff; border-radius: 5px; font-size: 16px;" />
                <button onclick="submitEmail()" style="width: 100%; padding: 15px; background: #007bff; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; font-weight: bold;">✅ Submit & Continue</button>
            </div>
        `;
    }

    window.submitEmail = function() {
        userName = document.getElementById("user-name").value.trim();
        userEmail = document.getElementById("user-email").value.trim();
        
        if (!userName || !userEmail) {
            alert("Please fill in both your name and email address!");
            return;
        }
        
        if (!isValidEmail(userEmail)) {
            alert("Please enter a valid email address!");
            return;
        }
        
        userMessage(`✅ Name: ${userName}, Email: ${userEmail}`);
        botMessage(`Perfect! We have your contact information.`);
        
        showBookingSummary();
    };

    function showBookingSummary() {
        botMessage("📋 Booking Summary:");
        chatOutput.innerHTML += `<div class="message bot"><div class="text">👤 Name: ${userName}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📧 Email: ${userEmail}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📅 Date: ${selectedTime}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">🔒 Session: ${selectedPrivacy}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📝 Notes: ${additionalInfo}</div></div>`;
        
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
        }
    }

    function confirmBooking() {
        const data = {
            userName: userName,
            userEmail: userEmail,
            selectedTime: selectedTime,
            selectedPrivacy: selectedPrivacy,
            additionalInfo: additionalInfo
        };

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
        userResponses = [];
        selectedTime = null;
        selectedPrivacy = null;
        additionalInfo = null;
        userEmail = null;
        userName = null;
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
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
