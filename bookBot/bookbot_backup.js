document.addEventListener("DOMContentLoaded", function() {
    const chatOutput = document.getElementById("chat-output");
    const responseArea = document.getElementById("response-area");

    let userResponses = [];  // Array to store all user responses
    let selectedTime;  // Variable to store the selected time
    let selectedPrivacy;  // Variable to store the selected privacy
    let additionalInfo;  // Variable to store additional information
    let userEmail;  // Variable to store user's email address
    let userName;  // Variable to store user's name

    // Initial greeting message from the bot
    botMessage("Hello! Would you like to book an Appointment?");
    addResponseButtons(["Yes", "No"], handleInitialResponse);

    function handleInitialResponse(response) {
        userMessage(response);
        userResponses.push(response); // Store response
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
            goToHome(); // Redirect to home.php
        } else if (option === "Full Listing") {
            goToListings(); // Redirect to listings.php
        }
    }

    function goToHome() {
        window.location.href = "home.php"; // Replace with your actual home page URL
    }

    function goToListings() {
        window.location.href = "listings.php"; // Replace with your actual listings page URL
    }

    function handleTimeSelection(time) {
        userMessage(time);
        userResponses.push(time); // Store selected time
        selectedTime = time;  // Store selected time for later use
        botMessage(`You selected ${time}. Would you like the property viewing to be Public or Private?`);
        addResponseButtons(["Public", "Private"], handlePrivacySelection);
    }

    function handlePrivacySelection(privacy) {
        userMessage(privacy);
        userResponses.push(privacy); // Store privacy choice
        selectedPrivacy = privacy;  // Store selected privacy for later use
        botMessage(`You chose a ${privacy} session.`);
        askForAdditionalInfo(); // Ask if they want to add anything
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
            additionalInfo = "None"; // Set default value
            // FORCE EMAIL COLLECTION - bypass everything else
            forceEmailCollection();
        }
    }

    function forceEmailCollection() {
        // Clear everything and force email collection
        responseArea.innerHTML = "";
        botMessage("📧 REQUIRED: Enter your email to receive booking confirmation");
        
        responseArea.innerHTML = `
            <div class="user-response-box">
                <input type="text" id="user-name" placeholder="👤 Your full name..." style="width: 100%; margin-bottom: 10px; padding: 15px; border: 3px solid #ff6b6b; border-radius: 5px; font-size: 16px;" required />
                <input type="email" id="user-email" placeholder="📧 Your email address..." style="width: 100%; margin-bottom: 10px; padding: 15px; border: 3px solid #ff6b6b; border-radius: 5px; font-size: 16px;" required />
                <button class="user-button" onclick="forceSubmitContact()" style="width: 100%; padding: 15px; background: #ff6b6b; color: white; border: none; border-radius: 5px; font-size: 18px; cursor: pointer; font-weight: bold;">📧 SUBMIT EMAIL NOW</button>
            </div>
        `;
    }

    window.forceSubmitContact = function() {
        userName = document.getElementById("user-name").value;
        userEmail = document.getElementById("user-email").value;
        
        if (!userName || !userEmail) {
            alert("BOTH NAME AND EMAIL ARE REQUIRED!");
            return;
        }
        
        if (!isValidEmail(userEmail)) {
            alert("Please enter a VALID email address!");
            return;
        }
        
        userMessage(`✅ Contact Info: ${userName} - ${userEmail}`);
        botMessage(`Perfect! Email confirmed: ${userEmail}`);
        
        // Now show final summary and offer booking
        setTimeout(() => {
            showFinalSummaryAndBook();
        }, 1000);
    };

    function showFinalSummaryAndBook() {
        botMessage("📋 FINAL BOOKING SUMMARY:");
        chatOutput.innerHTML += `<div class="message bot"><div class="text">👤 Name: ${userName}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📧 Email: ${userEmail}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📅 Date: ${selectedTime}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">🔒 Privacy: ${selectedPrivacy}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📝 Notes: ${additionalInfo}</div></div>`;
        
        chatOutput.scrollTop = chatOutput.scrollHeight;
        
        setTimeout(() => {
            botMessage("Ready to confirm your booking?");
            addResponseButtons(["✅ CONFIRM BOOKING", "❌ Cancel"], handleFinalBookingResponse);
        }, 1000);
    }

    function handleFinalBookingResponse(response) {
        userMessage(response);
        if (response === "✅ CONFIRM BOOKING") {
            book();  // Proceed with the booking process
        } else {
            botMessage("Booking cancelled.");
        }
    }

    function askForContactInfo() {
        botMessage("📧 IMPORTANT: Please enter your email address to receive booking confirmation:");
        responseArea.innerHTML = `
            <div class="user-response-box">
                <input type="text" id="user-name" placeholder="👤 Enter your full name..." style="width: 100%; margin-bottom: 10px; padding: 10px; border: 2px solid #007bff; border-radius: 5px; font-size: 14px;" />
                <input type="email" id="user-email" placeholder="📧 Enter your email address..." style="width: 100%; margin-bottom: 10px; padding: 10px; border: 2px solid #007bff; border-radius: 5px; font-size: 14px;" />
                <button class="user-button" onclick="submitContactInfo()" style="width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">📧 Submit Contact Info</button>
            </div>
        `;
    }

    // Ensure submitInfo is defined in the global scope
    window.submitInfo = function() {
        additionalInfo = document.getElementById("additional-info").value; // Get value from the input
        userMessage(additionalInfo ? additionalInfo : "No additional information."); // Display user input or default message
        userResponses.push(additionalInfo); // Store the additional info in the userResponses array
        botMessage("Thank you for your response!"); // Acknowledge the response

        // FORCE EMAIL COLLECTION
        forceEmailCollection();
    };

    // Function to submit contact information
    window.submitContactInfo = function() {
        userName = document.getElementById("user-name").value;
        userEmail = document.getElementById("user-email").value;
        
        if (!userName || !userEmail) {
            alert("Please fill in both name and email fields.");
            return;
        }
        
        if (!isValidEmail(userEmail)) {
            alert("Please enter a valid email address.");
            return;
        }
        
        userMessage(`Name: ${userName}, Email: ${userEmail}`);
        botMessage(`Thank you, ${userName}! We have your contact information.`);
        
        // Show complete booking summary with contact info
        showCompleteBookingSummary();
        offerBooking(); // Present booking option
    };

    function showCompleteBookingSummary() {
        botMessage("Complete Booking Summary:");
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📧 Email: ${userEmail}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">👤 Name: ${userName}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">📅 Date chosen: ${selectedTime}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">🔒 Session chosen: ${selectedPrivacy}</div></div>`;
        
        if (additionalInfo && additionalInfo !== "None") {
            chatOutput.innerHTML += `<div class="message bot"><div class="text">📝 Additional information: ${additionalInfo}</div></div>`;
        } else {
            chatOutput.innerHTML += `<div class="message bot"><div class="text">📝 No additional information provided.</div></div>`;
        }

        chatOutput.scrollTop = chatOutput.scrollHeight; // Scroll to the bottom
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function displayUserResponses() {
        console.log("displayUserResponses called - about to ask for contact info");
        chatOutput.innerHTML = ""; // Clear previous messages to avoid duplicates
        botMessage("You have selected:");
        chatOutput.innerHTML += `<div class="message bot"><div class="text">Date chosen: ${selectedTime}</div></div>`;
        chatOutput.innerHTML += `<div class="message bot"><div class="text">Session chosen: ${selectedPrivacy}</div></div>`;
        
        if (additionalInfo && additionalInfo !== "None") {
            chatOutput.innerHTML += `<div class="message bot"><div class="text">Additional information provided: ${additionalInfo}</div></div>`;
        } else {
            chatOutput.innerHTML += `<div class="message bot"><div class="text">No additional information provided.</div></div>`;
        }

        chatOutput.scrollTop = chatOutput.scrollHeight; // Scroll to the bottom
        
        // FORCE the contact info request - do NOT call anything else
        setTimeout(() => {
            console.log("About to call askForContactInfo");
            // Clear the response area first to prevent conflicts
            responseArea.innerHTML = "";
            askForContactInfo();
        }, 500); // Shorter delay
        
        // Return early to prevent any other function calls
        return;
    }

    function offerBooking() {
        botMessage("Would you like to confirm your booking?");
        addResponseButtons(["Confirm Booking", "Cancel"], handleBookingResponse); // Dynamically adding booking options
    }

    function handleBookingResponse(response) {
        userMessage(response);
        if (response === "Confirm Booking") {
            book();  // Proceed with the booking process
        } else {
            botMessage("Your booking has been canceled.");
        }
    }

    function book() {
        // Ensure we have the required data
        if (!userName || !userEmail) {
            botMessage("Error: Missing contact information. Please provide your name and email first.");
            return;
        }

        // Prepare data to send
        const data = {
            userName: userName,
            userEmail: userEmail,
            selectedTime: selectedTime,
            selectedPrivacy: selectedPrivacy,
            additionalInfo: additionalInfo || "None"
        };

        console.log("Sending booking data:", data); // Debug log

        // Send POST request to PHP script
        fetch('bookBot/sendEmail.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(data),
        })
        .then(response => response.text())
        .then(responseText => {
            console.log("Server response:", responseText); // Debug log
            // Show confirmation message
            botMessage("Your booking has been confirmed! " + responseText);
            responseArea.innerHTML = ""; // Clear the buttons and input
            userResponses = []; // Clear user responses for new session
            selectedTime = null; // Reset selected time
            selectedPrivacy = null; // Reset selected privacy
            additionalInfo = null; // Reset additional information
            userEmail = null; // Reset user email
            userName = null; // Reset user name
        })
        .catch(error => {
            console.error("Booking error:", error); // Debug log
            botMessage("There was an error processing your booking. Please try again.");
        });
    }

    function endChat() {
        botMessage("Goodbye! Thank you for chatting with us.");
        responseArea.innerHTML = '<div class="user-response-box"><button class="user-button" onclick="search()">Search</button></div>';
        userResponses = []; // Clear user responses for new session
        selectedTime = null; // Reset selected time
        selectedPrivacy = null; // Reset selected privacy
        additionalInfo = null; // Reset additional information
        userEmail = null; // Reset user email
        userName = null; // Reset user name
    }

    function search() {
        botMessage("You can now search for topics!");
    }

    // Utility functions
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
